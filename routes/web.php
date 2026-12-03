<?php

use App\Http\Controllers\Admin\{CategoryController, IngredientController, MenuController, QuotaController, ReportController, StaffController, VerificationController};
use App\Http\Controllers\Api\QuotaApiController;
use App\Http\Controllers\{DashboardController, KatalogController, OrderController, ProfileController, ReceiptController};
use App\Http\Controllers\Staff\KitchenDeliveryController;
use App\Http\Controllers\SuperAdmin\{ActivityLogController, SettingController, UserRoleController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Utama, Katalog & Detail Menu Publik
Route::get('/', [KatalogController::class, 'landing'])->name('landing');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{menu}', [KatalogController::class, 'show'])->name('katalog.show');

// API Kalender Kuota (publik agar bisa dilihat di kalender)
Route::get('/data/kuota', [QuotaApiController::class, 'index'])->name('api.quotas');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn (Request $request) => redirect($request->user()->dashboardRoute()))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/data/pesanan/{order}/status', [QuotaApiController::class, 'orderStatus'])->name('api.orders.status');
    Route::get('/struk/{order}', [ReceiptController::class, 'show'])->name('struk.show');

    // Superadmin
    Route::prefix('superadmin')->name('superadmin.')->middleware('role:superadmin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'superadmin'])->name('dashboard');
        Route::resource('users', UserRoleController::class)->except(['show']);
        Route::patch('/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('users.role.update');
        Route::patch('/users/{user}/toggle-active', [UserRoleController::class, 'toggleActive'])->name('users.toggle-active');
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Pelanggan
    Route::middleware('role:pelanggan')->group(function () {
        Route::get('/pelanggan/dashboard', [DashboardController::class, 'pelanggan'])->name('pelanggan.dashboard');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/payment', [OrderController::class, 'uploadPayment'])->name('orders.payment');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    });

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('ingredients', IngredientController::class)->except(['show']);
        Route::resource('menus', MenuController::class)->except(['show']);
        Route::post('/quotas/upsert', [QuotaController::class, 'upsert'])->name('quotas.upsert');
        Route::resource('quotas', QuotaController::class)->except(['show']);
        Route::resource('staff', StaffController::class)->except(['show']);

        Route::get('/orders', [VerificationController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/verify', [VerificationController::class, 'verify'])->name('orders.verify');
        Route::post('/orders/{order}/cancel', [VerificationController::class, 'cancel'])->name('orders.cancel');
    });

    // Laporan (Admin & Superadmin)
    Route::prefix('admin')->name('admin.')->middleware('role:admin,superadmin')->group(function () {
        Route::get('/reports/penjualan', [ReportController::class, 'penjualan'])->name('reports.penjualan');
        Route::get('/reports/bahan-baku', [ReportController::class, 'rekapBahanBaku'])->name('reports.bahan-baku');
    });

    // Staff
    Route::prefix('staff')->name('staff.')->middleware('role:staff')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');
        Route::get('/orders', [KitchenDeliveryController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [KitchenDeliveryController::class, 'updateStatus'])->name('orders.status');
    });
});

require __DIR__.'/auth.php';
