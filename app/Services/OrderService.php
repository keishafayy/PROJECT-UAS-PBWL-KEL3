<?php

namespace App\Services;

use App\Models\{DailyQuota, Menu, Order};
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(
        int $userId,
        string $tanggalKirim,
        array $items,
        string $alamat,
        ?string $catatan = null
    ): Order {
        return DB::transaction(function () use ($userId, $tanggalKirim, $items, $alamat, $catatan) {
            $quota = DailyQuota::whereDate('tanggal', $tanggalKirim)->lockForUpdate()->first();

            if (! $quota || $quota->kuota <= 0) {
                throw new Exception('Kuota pemesanan untuk tanggal ini belum dibuka atau tidak tersedia.');
            }

            $pendingCount = Order::whereDate('tanggal_kirim', $tanggalKirim)
                ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'])
                ->count();

            $sisaTersedia = $quota->kuota - $quota->terpakai - $pendingCount;
            if ($sisaTersedia <= 0) {
                throw new Exception('Kuota pemesanan untuk tanggal ini sudah penuh.');
            }

            $totalHarga = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $menu = Menu::with('category')->lockForUpdate()->findOrFail($item['menu_id']);

                if (! $menu->is_active || ! $menu->category?->is_active) {
                    throw new Exception("Menu {$menu->nama} sedang tidak aktif.");
                }

                $minPorsi = max(1, (int) ($menu->min_porsi ?? 1));
                if ((int) $item['jumlah'] < $minPorsi) {
                    throw new Exception("Minimal pemesanan menu {$menu->nama} adalah {$minPorsi} porsi.");
                }

                if ($menu->stok < $item['jumlah']) {
                    throw new Exception("Stok menu {$menu->nama} tidak mencukupi (tersisa {$menu->stok} porsi).");
                }

                $totalHarga += $menu->harga * $item['jumlah'];
                $orderItemsData[] = [
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $menu->harga,
                ];
            }

            $kodeInvoice = $this->generateKodeInvoice();

            $order = Order::create([
                'kode_invoice' => $kodeInvoice,
                'user_id' => $userId,
                'tanggal_kirim' => $tanggalKirim,
                'status' => 'menunggu_pembayaran',
                'total' => $totalHarga,
                'alamat_pengiriman' => $alamat,
                'catatan' => $catatan,
            ]);

            $order->items()->createMany($orderItemsData);
            $order->payment()->create([
                'metode' => 'Transfer (simulasi)',
                'status' => 'belum_bayar',
            ]);

            return $order;
        });
    }

    public function verifyPayment(Order $order, bool $isValid, ?string $catatan = null, ?int $verifiedBy = null): Order
    {
        return DB::transaction(function () use ($order, $isValid, $catatan, $verifiedBy) {
            if ($order->status !== 'menunggu_verifikasi') {
                throw new Exception('Pesanan tidak dalam status menunggu verifikasi.');
            }

            if (! $isValid) {
                if (blank($catatan)) {
                    throw new Exception('Alasan penolakan wajib diisi.');
                }

                $order->update(['status' => 'ditolak']);
                $order->payment()->updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'status' => 'ditolak',
                        'catatan_penolakan' => $catatan,
                        'catatan_admin' => $catatan,
                        'verified_by' => $verifiedBy,
                        'verified_at' => now(),
                    ]
                );

                return $order;
            }

            $quota = DailyQuota::whereDate('tanggal', $order->tanggal_kirim->toDateString())
                ->lockForUpdate()
                ->firstOrFail();

            if ($quota->sisaKuota() < 1) {
                throw new Exception('Kuota pada tanggal kirim sudah penuh.');
            }
            $quota->increment('terpakai', 1);

            foreach ($order->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item->menu_id);
                if ($menu->stok < $item->jumlah) {
                    throw new Exception("Stok {$menu->nama} tidak mencukupi saat akan dikonfirmasi.");
                }
                $menu->decrement('stok', $item->jumlah);
            }

            $order->update(['status' => 'dikonfirmasi']);
            $order->payment()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'status' => 'lunas',
                    'catatan_penolakan' => null,
                    'catatan_admin' => $catatan,
                    'verified_by' => $verifiedBy,
                    'verified_at' => now(),
                ]
            );

            $order->delivery()->updateOrCreate(
                ['order_id' => $order->id],
                ['status' => 'belum_diantar']
            );

            return $order;
        });
    }

    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order->loadMissing('items');

            if (in_array($order->status, ['selesai', 'dibatalkan'], true)) {
                throw new Exception('Pesanan yang sudah selesai atau dibatalkan tidak dapat dibatalkan lagi.');
            }

            $sudahPotongStok = in_array($order->status, ['dikonfirmasi', 'dimasak', 'siap', 'diantar'], true);

            if ($sudahPotongStok) {
                $quota = DailyQuota::whereDate('tanggal', $order->tanggal_kirim->toDateString())
                    ->lockForUpdate()
                    ->first();
                if ($quota && $quota->terpakai > 0) {
                    $quota->decrement('terpakai', 1);
                }

                foreach ($order->items as $item) {
                    Menu::where('id', $item->menu_id)->increment('stok', $item->jumlah);
                }
            }

            $order->update(['status' => 'dibatalkan']);
            $order->payment()?->update(['status' => 'dibatalkan']);
            return $order;
        });
    }

    private function generateKodeInvoice(): string
    {
        $datePrefix = 'INV-' . now()->format('Ymd') . '-';

        $latestInvoice = Order::where('kode_invoice', 'like', $datePrefix . '%')
            ->lockForUpdate()
            ->orderByDesc('kode_invoice')
            ->value('kode_invoice');

        $nextNumber = 1;
        if ($latestInvoice) {
            $parts = explode('-', $latestInvoice);
            $lastSeq = (int) end($parts);
            $nextNumber = $lastSeq + 1;
        }

        return $datePrefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
