<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{DailyQuota, Order};
use Carbon\Carbon;
use Illuminate\Http\Request;

class QuotaApiController extends Controller
{
    public function index(Request $request)
    {
        $bulanInput = $request->input('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', (string) $bulanInput)) {
            $bulanInput = now()->format('Y-m');
        }

        $start = Carbon::createFromFormat('Y-m-d', "{$bulanInput}-01")->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $today = now()->toDateString();

        $quotasByDate = DailyQuota::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($q) => $q->tanggal->toDateString());

        $pendingCounts = Order::whereBetween('tanggal_kirim', [$start->toDateString(), $end->toDateString()])
            ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'])
            ->selectRaw('DATE(tanggal_kirim) as tgl, COUNT(*) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $days = [];
        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addDay()) {
            $dateStr = $cursor->toDateString();
            $quota = $quotasByDate->get($dateStr);
            $kuotaVal = $quota?->kuota ?? 0;
            $terpakaiVal = $quota?->terpakai ?? 0;
            $pendingVal = (int) ($pendingCounts[$dateStr] ?? 0);
            $sisaVal = $quota ? max(0, $kuotaVal - $terpakaiVal - $pendingVal) : 0;
            $isPast = $dateStr <= $today;

            if ($isPast) {
                $status = 'lewat';
            } elseif (! $quota || $kuotaVal <= 0) {
                $status = 'belum_dibuka';
            } elseif ($sisaVal <= 0) {
                $status = 'penuh';
            } else {
                $status = 'tersedia';
            }

            $days[] = [
                'tanggal' => $dateStr,
                'hari' => (int) $cursor->day,
                'kuota' => $kuotaVal,
                'terpakai' => $terpakaiVal,
                'pending' => $pendingVal,
                'sisa' => $sisaVal,
                'is_past' => $isPast,
                'is_available' => ! $isPast && $status === 'tersedia',
                'status' => $status,
            ];
        }

        $upcoming = DailyQuota::whereDate('tanggal', '>', $today)
            ->orderBy('tanggal')
            ->get()
            ->map(function ($q) {
                $dateStr = $q->tanggal->toDateString();
                $pending = Order::whereDate('tanggal_kirim', $dateStr)
                    ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'])
                    ->count();
                $sisa = max(0, $q->kuota - $q->terpakai - $pending);

                return [
                    'tanggal' => $dateStr,
                    'kuota' => $q->kuota,
                    'terpakai' => $q->terpakai,
                    'pending' => $pending,
                    'sisa' => $sisa,
                    'status' => $sisa > 0 ? 'tersedia' : 'penuh',
                ];
            });

        return response()->json([
            'bulan' => $bulanInput,
            'today' => $today,
            'days' => $days,
            'data' => $upcoming,
        ]);
    }

    public function orderStatus(Order $order)
    {
        $this->authorize('view', $order);

        return response()->json([
            'order_id' => $order->id,
            'kode_invoice' => $order->kode_invoice,
            'status' => $order->status,
            'payment_status' => $order->payment?->status,
            'delivery_status' => $order->delivery?->status,
        ]);
    }
}
