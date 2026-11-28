<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{DailyQuota, Order};
use Illuminate\Http\Request;

class QuotaApiController extends Controller
{
    public function index(Request $request)
    {
        $quotas = DailyQuota::whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->get()
            ->map(function ($q) {
                $sisa = $q->sisaKuota();
                return [
                    'tanggal' => $q->tanggal->toDateString(),
                    'kuota' => $q->kuota,
                    'terpakai' => $q->terpakai,
                    'sisa' => $sisa,
                    'status' => $sisa > 0 ? 'tersedia' : 'penuh',
                ];
            });

        return response()->json(['data' => $quotas]);
    }

    public function orderStatus(Order $order)
    {
        $this->authorize('view', $order);

        return response()->json([
            'order_id' => $order->id,
            'status' => $order->status,
            'payment_status' => $order->payment?->status,
            'delivery_status' => $order->delivery?->status,
        ]);
    }
}