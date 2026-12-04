<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UploadPaymentRequest;
use App\Models\{BusinessSetting, Menu, Order};
use App\Services\{ActivityLogger, OrderService};
use App\Support\MediaStorage;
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

    public function create(Request $request): Response
    {
        $menus = Menu::with('category')
            ->where('is_active', true)
            ->where('stok', '>', 0)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->orderBy('nama')
            ->get();

        return Inertia::render('Orders/Create', [
            'menus' => $menus,
            'preselectedMenuId' => $request->integer('menu_id') ?: null,
            'initialBulan' => now()->addDay()->format('Y-m'),
        ]);
    }

    public function show(Order $order): Response
    {
        $user = auth()->user();
        if ($user->id !== $order->user_id && ! in_array($user->role, ['admin', 'staff', 'superadmin'], true) && ! $user->hasAnyRole(['admin', 'staff', 'superadmin'])) {
            abort(403);
        }

        $this->authorize('view', $order);

        $order->load([
            'items.menu',
            'payment.verifier',
            'delivery.staff',
        ]);

        return Inertia::render('Orders/Show', [
            'order' => $order,
            'businessSetting' => BusinessSetting::current(),
        ]);
    }

    public function store(
        StoreOrderRequest $request,
        OrderService $orderService
    ) {
        $validated = $request->validated();

        try {
            $order = $orderService->createOrder(
                auth()->id(),
                $validated['tanggal_kirim'],
                $validated['items'],
                $validated['alamat_pengiriman'],
                $validated['catatan'] ?? null
            );

            ActivityLogger::log(
                $request->user(),
                'order_created',
                "Pelanggan membuat pesanan {$order->kode_invoice}.",
                $order
            );

            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'success',
                    "Pesanan {$order->kode_invoice} dibuat, silakan unggah bukti bayar."
                );
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function uploadPayment(
        UploadPaymentRequest $request,
        Order $order
    ) {
        $this->authorize('update', $order);

        if ($order->payment?->status === 'lunas') {
            return back()->with(
                'error',
                'Pembayaran sudah diverifikasi, tidak bisa diganti.'
            );
        }

        $oldPath = $order->payment?->bukti_bayar;

        $path = MediaStorage::store(
            $request->file('bukti_bayar'),
            'bukti-bayar'
        );

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'bukti_bayar' => $path,
                'metode' => 'Transfer (simulasi)',
                'status' => 'menunggu_verifikasi',
                'catatan_penolakan' => null,
            ]
        );

        MediaStorage::deleteIfManaged($oldPath, ['bukti-bayar/']);

        $order->update([
            'status' => 'menunggu_verifikasi',
        ]);

        ActivityLogger::log(
            $request->user(),
            'payment_uploaded',
            "Pelanggan mengunggah bukti pembayaran untuk {$order->kode_invoice}.",
            $order
        );

        return back()->with(
            'success',
            'Bukti pembayaran berhasil diperbarui dan menunggu verifikasi admin.'
        );
    }

    public function cancel(
        Request $request,
        Order $order,
        OrderService $orderService
    ) {
        $this->authorize('cancel', $order);

        $orderService->cancelOrder($order);

        ActivityLogger::log(
            $request->user(),
            'order_cancelled',
            "Pelanggan membatalkan pesanan {$order->kode_invoice}.",
            $order
        );

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan.'
        );
    }
}
