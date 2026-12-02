<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DailyQuota;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function superadmin(): Response
    {
        return Inertia::render('SuperAdmin/Dashboard', [
            'stats' => [
                'totalUsers' => User::count(),
                'adminCount' => User::where('role', 'admin')->count(),
                'staffCount' => User::where('role', 'staff')->count(),
                'pelangganCount' => User::where('role', 'pelanggan')->count(),
                'inactiveUsers' => User::where('is_active', false)->count(),
                'totalOrders' => Order::count(),
            ],
            'recentLogs' => ActivityLog::with('user')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    public function admin(): Response
    {
        $today = now()->toDateString();
        $todayQuota = DailyQuota::whereDate('tanggal', $today)->first();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'pesananHariIni' => Order::whereDate('tanggal_kirim', $today)->count(),
                'menungguVerifikasi' => Order::where('status', 'menunggu_verifikasi')->count(),
                'kuotaTerpakai' => $todayQuota?->terpakai ?? 0,
                'kuotaTotal' => $todayQuota?->kuota ?? 0,
                'totalMenu' => Menu::count(),
            ],
            'recentOrders' => Order::with(['user', 'payment'])
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }

    public function staff(): Response
    {
        $today = now()->toDateString();
        $todayOrders = Order::with(['user', 'items.menu'])
            ->whereDate('tanggal_kirim', $today)
            ->whereIn('status', ['dikonfirmasi', 'dimasak', 'siap', 'diantar', 'selesai'])
            ->orderBy('id')
            ->get();

        return Inertia::render('Staff/Dashboard', [
            'tanggal' => $today,
            'stats' => [
                'perluDimasak' => $todayOrders->where('status', 'dikonfirmasi')->count(),
                'sedangDimasak' => $todayOrders->where('status', 'dimasak')->count(),
                'siapDiantar' => $todayOrders->where('status', 'siap')->count(),
                'dalamAntar' => $todayOrders->where('status', 'diantar')->count(),
                'selesai' => $todayOrders->where('status', 'selesai')->count(),
            ],
            'orders' => $todayOrders->take(8)->values(),
        ]);
    }

    public function pelanggan(Request $request): Response
    {
        $userId = $request->user()->id;

        return Inertia::render('Pelanggan/Dashboard', [
            'stats' => [
                'totalPesanan' => Order::where('user_id', $userId)->count(),
                'menungguBayar' => Order::where('user_id', $userId)->whereIn('status', ['menunggu_pembayaran', 'ditolak'])->count(),
                'sedangDiproses' => Order::where('user_id', $userId)->whereIn('status', ['menunggu_verifikasi', 'dikonfirmasi', 'dimasak', 'siap', 'diantar'])->count(),
                'selesai' => Order::where('user_id', $userId)->where('status', 'selesai')->count(),
            ],
            'recentOrders' => Order::with(['items.menu', 'payment'])
                ->where('user_id', $userId)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
