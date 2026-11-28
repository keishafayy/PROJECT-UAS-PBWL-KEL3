<?php

namespace App\Http\Controllers;

use App\Models\{Menu, Order};
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.menu', 'payment', 'delivery'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::where('stok', '>', 0)->orderBy('nama')->get();
        return view('orders.create', compact('menus'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load(['items.menu', 'payment', 'delivery']);

        return view('orders.show', compact('order'));
    }

    public function store(Request $request, OrderService $orderService)
    {
        $validated = $request->validate([
            'tanggal_kirim' => ['required', 'date', 'after:today'],
            'alamat_pengiriman' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $order = $orderService->createOrder(
                auth()->id(),
                $validated['tanggal_kirim'],
                $validated['items'],
                $validated['alamat_pengiriman']
            );

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan dibuat, silakan unggah bukti bayar.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function uploadPayment(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            ['bukti_bayar' => $path, 'status' => 'menunggu']
        );

        $order->update(['status' => 'menunggu_verifikasi']);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function cancel(Order $order, OrderService $orderService)
    {
        $this->authorize('view', $order);
        $orderService->cancelOrder($order);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}