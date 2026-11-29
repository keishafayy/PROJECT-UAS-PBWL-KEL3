<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function rekapBahanBaku(Request $request): Response
    {
        $tanggal = $request->input('tanggal', now()->addDay()->toDateString());

        $rekap = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('menu_ingredients', 'order_items.menu_id', '=', 'menu_ingredients.menu_id')
            ->join('ingredients', 'menu_ingredients.ingredient_id', '=', 'ingredients.id')
            ->whereDate('orders.tanggal_kirim', $tanggal)
            ->whereIn('orders.status', ['dikonfirmasi', 'dimasak', 'siap'])
            ->select(
                'ingredients.id',
                'ingredients.nama as nama_bahan',
                'ingredients.satuan',
                DB::raw('SUM(order_items.jumlah * menu_ingredients.takaran) as total_kebutuhan')
            )
            ->groupBy('ingredients.id', 'ingredients.nama', 'ingredients.satuan')
            ->orderBy('ingredients.nama')
            ->get();

        return Inertia::render('Admin/Reports/BahanBaku', [
            'rekap' => $rekap,
            'tanggal' => $tanggal,
        ]);
    }

    public function penjualan(Request $request): Response
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $statusValid = ['dikonfirmasi', 'dimasak', 'siap', 'diantar', 'selesai'];

        $penjualanHarian = Order::whereIn('status', $statusValid)
            ->whereYear('tanggal_kirim', substr($bulan, 0, 4))
            ->whereMonth('tanggal_kirim', (int) substr($bulan, 5, 2))
            ->select(
                'tanggal_kirim',
                DB::raw('COUNT(id) as total_pesanan'),
                DB::raw('SUM(total) as total_omzet')
            )
            ->groupBy('tanggal_kirim')
            ->orderBy('tanggal_kirim')
            ->get();

        $totalBulanan = $penjualanHarian->sum('total_omzet');

        $menuTerlaris = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->whereIn('orders.status', $statusValid)
            ->select(
                'menus.nama',
                DB::raw('SUM(order_items.jumlah) as total_terjual'),
                DB::raw('SUM(order_items.jumlah * order_items.harga_satuan) as total_pendapatan')
            )
            ->groupBy('menus.id', 'menus.nama')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Reports/Penjualan', [
            'penjualanHarian' => $penjualanHarian,
            'totalBulanan' => $totalBulanan,
            'menuTerlaris' => $menuTerlaris,
            'bulan' => $bulan,
        ]);
    }
}
