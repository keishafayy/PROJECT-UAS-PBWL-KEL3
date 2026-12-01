<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UploadPaymentRequest;
use App\Models\{Menu, Order};
use App\Services\OrderService;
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

    public function store(StoreOrderRequest $request, OrderService $orderService)
    {
        $validated = $request->validated();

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

    public function uploadPayment(UploadPaymentRequest $request, Order $order)
    {
        $this->authorize('update', $order);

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
        $this->authorize('cancel', $order);
        $orderService->cancelOrder($order);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
