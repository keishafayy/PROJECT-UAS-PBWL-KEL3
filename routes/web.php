<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{KatalogController, OrderController};
use App\Http\Controllers\Auth\{RegisteredUserController, AuthenticatedSessionController};
use App\Http\Controllers\Api\QuotaApiController;
use App\Http\Controllers\SuperAdmin\UserRoleController;
use App\Http\Controllers\Admin\{MenuController, CategoryController, IngredientController, QuotaController, StaffController, VerificationController, ReportController};
use App\Http\Controllers\Staff\KitchenDeliveryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman Utama & Katalog Publik
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');

// API Kalender Kuota (publik agar bisa dilihat di kalender)
Route::get('/api/quotas', [QuotaApiController::class, 'index'])->name('api.quotas');

// Guest (Register & Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn (Request $request) => redirect($request->user()->dashboardRoute()))->name('dashboard');
    Route::get('/api/orders/{order}/status', [QuotaApiController::class, 'orderStatus'])->name('api.orders.status');

    // Superadmin
    Route::prefix('superadmin')->name('superadmin.')->middleware('role:superadmin')->group(function () {
        Route::resource('users', UserRoleController::class)->except(['show']);
        Route::patch('/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('users.role.update');
    });

    // Pelanggan
    Route::middleware('role:pelanggan')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/payment', [OrderController::class, 'uploadPayment'])->name('orders.payment');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    });

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('ingredients', IngredientController::class)->except(['show']);
        Route::resource('menus', MenuController::class)->except(['show']);
        Route::resource('quotas', QuotaController::class)->except(['show']);
        Route::resource('staff', StaffController::class)->except(['show']);

        Route::get('/orders', [VerificationController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/verify', [VerificationController::class, 'verify'])->name('orders.verify');
        Route::get('/reports/penjualan', [ReportController::class, 'penjualan'])->name('reports.penjualan');
        Route::get('/reports/bahan-baku', [ReportController::class, 'rekapBahanBaku'])->name('reports.bahan-baku');
    });

    // Staff
    Route::prefix('staff')->name('staff.')->middleware('role:staff')->group(function () {
        Route::get('/orders', [KitchenDeliveryController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [KitchenDeliveryController::class, 'updateStatus'])->name('orders.status');
    });
});
require __DIR__.'/auth.php';
