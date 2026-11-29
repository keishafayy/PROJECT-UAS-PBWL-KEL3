<?php

namespace App\Http\Controllers;

use App\Models\{Menu, Order};
use App\Services\OrderService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(): Response
    {
        $orders = Order::with(['items.menu', 'payment', 'delivery'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
        ]);
    }

    public function create(): Response
    {
        $menus = Menu::where('stok', '>', 0)->orderBy('nama')->get();

        return Inertia::render('Orders/Create', [
            'menus' => $menus,
        ]);
    }

    public function show(Order $order): Response
    {
        $this->authorize('view', $order);
        $order->load(['items.menu', 'payment', 'delivery.staff']);

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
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
