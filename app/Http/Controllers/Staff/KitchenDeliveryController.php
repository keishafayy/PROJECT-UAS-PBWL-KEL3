<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class KitchenDeliveryController extends Controller
{
    private const ALLOWED_TRANSITIONS = [
        'dikonfirmasi' => 'dimasak',
        'dimasak' => 'siap',
        'siap' => 'diantar',
        'diantar' => 'selesai',
    ];

    public function index(Request $request): Response
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $orders = Order::with(['user', 'items.menu.category', 'payment', 'delivery.staff'])
            ->whereDate('tanggal_kirim', $tanggal)
            ->whereIn('status', ['dikonfirmasi', 'dimasak', 'siap', 'diantar', 'selesai'])
            ->orderBy('id')
            ->get();

        $cookingSummary = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->leftJoin('categories', 'menus.category_id', '=', 'categories.id')
            ->whereDate('orders.tanggal_kirim', $tanggal)
            ->whereIn('orders.status', ['dikonfirmasi', 'dimasak', 'siap'])
            ->select(
                'menus.id as menu_id',
                'menus.nama as menu_nama',
                'categories.nama as category_nama',
                DB::raw('SUM(order_items.jumlah) as total_porsi'),
                DB::raw('COUNT(DISTINCT orders.id) as jumlah_pesanan')
            )
            ->groupBy('menus.id', 'menus.nama', 'categories.nama')
            ->orderByDesc('total_porsi')
            ->get();

        return Inertia::render('Staff/Orders/Index', [
            'orders' => $orders,
            'cookingSummary' => $cookingSummary,
            'tanggal' => $tanggal,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $validated = $request->validated();
        $targetStatus = $validated['status'];
        $expectedNext = self::ALLOWED_TRANSITIONS[$order->status] ?? null;

        if ($expectedNext !== $targetStatus) {
            return back()->withErrors([
                'error' => "Status pesanan tidak boleh meloncat. Dari '{$order->status}' hanya boleh lanjut ke '" . ($expectedNext ?? 'tidak ada') . "'.",
            ]);
        }

        $order->update(['status' => $targetStatus]);

        if ($targetStatus === 'diantar') {
            $order->delivery()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'staff_id' => auth()->id(),
                    'status' => 'diantar',
                    'diantar_at' => now(),
                ]
            );
        } elseif ($targetStatus === 'selesai') {
            $order->delivery()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'staff_id' => $order->delivery?->staff_id ?? auth()->id(),
                    'status' => 'selesai',
                    'selesai_at' => now(),
                ]
            );
        }

        ActivityLogger::log(
            $request->user(),
            'order_status_updated',
            "Staff mengubah status {$order->kode_invoice} menjadi {$targetStatus}.",
            $order
        );

        return back()->with('success', "Status pesanan " . ($order->kode_invoice ?? "#{$order->id}") . " diperbarui menjadi {$targetStatus}.");
    }
}
