<?php

namespace App\Services;

use App\Models\{Order, Menu, DailyQuota};
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    public function createOrder(int $userId, string $tanggalKirim, array $items, string $alamat): Order
    {
        return DB::transaction(function () use ($userId, $tanggalKirim, $items, $alamat) {
            $quota = DailyQuota::where('tanggal', $tanggalKirim)->lockForUpdate()->first();
            if (!$quota || $quota->sisaKuota() <= 0) {
                throw new Exception('Kuota pemesanan untuk tanggal ini sudah penuh atau belum dibuka.');
            }

            $totalHarga = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);
                if ($menu->stok < $item['jumlah']) {
                    throw new Exception("Stok menu {$menu->nama} tidak mencukupi.");
                }

                $totalHarga += $menu->harga * $item['jumlah'];
                $orderItemsData[] = [
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $menu->harga,
                ];
            }

            $order = Order::create([
                'user_id' => $userId,
                'tanggal_kirim' => $tanggalKirim,
                'status' => 'menunggu_pembayaran',
                'total' => $totalHarga,
                'alamat_pengiriman' => $alamat,
            ]);

            $order->items()->createMany($orderItemsData);

            return $order;
        });
    }

    public function verifyPayment(Order $order, bool $isValid, ?string $catatan = null): Order
    {
        return DB::transaction(function () use ($order, $isValid, $catatan) {
            if ($order->status !== 'menunggu_verifikasi') {
                throw new Exception('Pesanan tidak dalam status menunggu verifikasi.');
            }

            if (!$isValid) {
                $order->update(['status' => 'ditolak']);
                $order->payment()->update([
                    'status' => 'ditolak',
                    'catatan_admin' => $catatan,
                ]);
                return $order;
            }

            $quota = DailyQuota::where('tanggal', $order->tanggal_kirim->toDateString())
                ->lockForUpdate()
                ->firstOrFail();

            if ($quota->sisaKuota() < 1) {
                throw new Exception('Kuota pada tanggal kirim sudah penuh.');
            }
            $quota->increment('terpakai', 1);

            foreach ($order->items as $item) {
                $menu = Menu::lockForUpdate()->findOrFail($item->menu_id);
                if ($menu->stok < $item->jumlah) {
                    throw new Exception("Stok {$menu->nama} habis saat akan dikonfirmasi.");
                }
                $menu->decrement('stok', $item->jumlah);
            }

            $order->update(['status' => 'dikonfirmasi']);
            $order->payment()->update([
                'status' => 'valid',
                'catatan_admin' => $catatan,
            ]);

            $order->delivery()->create(['status' => 'belum_diantar']);

            return $order;
        });
    }

    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $sudahPotongStok = in_array($order->status, ['dikonfirmasi', 'dimasak', 'siap']);

            if ($sudahPotongStok) {
                $quota = DailyQuota::where('tanggal', $order->tanggal_kirim->toDateString())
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
            return $order;
        });
    }
}