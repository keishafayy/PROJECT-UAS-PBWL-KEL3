<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.menu', 'payment'])
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function verify(Request $request, Order $order, OrderService $orderService)
    {
        $validated = $request->validate([
            'is_valid' => ['required', 'boolean'],
            'catatan_admin' => ['nullable', 'string'],
        ]);

        try {
            $orderService->verifyPayment(
                $order,
                (bool) $validated['is_valid'],
                $validated['catatan_admin'] ?? null
            );

            return back()->with('success', 'Status pembayaran pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}