<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyOrderRequest;
use App\Models\Order;
use App\Services\{ActivityLogger, OrderService};
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VerificationController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->input('status', '');

        $orders = Order::with(['user', 'items.menu', 'payment.verifier'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'menunggu_verifikasi' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'selectedStatus' => $status,
            'pendingCount' => Order::where('status', 'menunggu_verifikasi')->count(),
        ]);
    }

    public function verify(VerifyOrderRequest $request, Order $order, OrderService $orderService)
    {
        $validated = $request->validated();
        $isValid = (bool) $validated['is_valid'];
        $catatan = $validated['catatan_penolakan'] ?? $validated['catatan_admin'] ?? null;

        try {
            $orderService->verifyPayment($order, $isValid, $catatan, $request->user()->id);

            ActivityLogger::log(
                $request->user(),
                $isValid ? 'payment_verified' : 'payment_rejected',
                $isValid
                    ? "Admin menyetujui pembayaran {$order->kode_invoice}."
                    : "Admin menolak pembayaran {$order->kode_invoice}: {$catatan}",
                $order
            );

            return back()->with('success', $isValid
                ? 'Pembayaran disetujui (lunas) dan pesanan dikonfirmasi.'
                : 'Pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti bayar.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function cancel(Request $request, Order $order, OrderService $orderService)
    {
        try {
            $orderService->cancelOrder($order);

            ActivityLogger::log(
                $request->user(),
                'order_cancelled_by_admin',
                "Admin membatalkan pesanan {$order->kode_invoice} dan mengembalikan stok/kuota jika sudah terpakai.",
                $order
            );

            return back()->with('success', "Pesanan {$order->kode_invoice} berhasil dibatalkan.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
