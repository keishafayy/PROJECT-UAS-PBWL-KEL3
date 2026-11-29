<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KitchenDeliveryController extends Controller
{
    public function index(Request $request): Response
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $orders = Order::with(['user', 'items.menu', 'delivery.staff'])
            ->whereDate('tanggal_kirim', $tanggal)
            ->whereIn('status', ['dikonfirmasi', 'dimasak', 'siap', 'diantar', 'selesai'])
            ->orderBy('id')
            ->get();

        return Inertia::render('Staff/Orders/Index', [
            'orders' => $orders,
            'tanggal' => $tanggal,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:dimasak,siap,diantar,selesai'],
        ]);

        $order->update(['status' => $validated['status']]);

        if (in_array($validated['status'], ['diantar', 'selesai'])) {
            $order->delivery()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'staff_id' => auth()->id(),
                    'status' => $validated['status'],
                ]
            );
        }

        return back()->with('success', "Status pesanan #{$order->id} diperbarui menjadi {$validated['status']}.");
    }
}
