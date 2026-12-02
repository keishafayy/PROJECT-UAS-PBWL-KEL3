<?php

use App\Models\{Category, DailyQuota, Ingredient, Menu, Order, User};
use App\Services\OrderService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('staff mengubah status secara berurutan dan tidak boleh loncat serta mengisi tabel deliveries', function () {
    Storage::fake('public');

    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $admin = User::factory()->create(['role' => 'admin']);
    $staff = User::factory()->create(['role' => 'staff']);

    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Spesial',
        'harga' => 25000,
        'stok' => 50,
        'min_porsi' => 1,
        'is_active' => true,
    ]);

    $date = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $order = app(OrderService::class)->createOrder($pelanggan->id, $date, [['menu_id' => $menu->id, 'jumlah' => 4]], 'Jl. Uji No. 1');
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('bukti.png'),
    ]);
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/verify", ['is_valid' => true]);

    // Loncat status ditolak
    $this->actingAs($staff)->patch("/staff/orders/{$order->id}/status", ['status' => 'siap'])
        ->assertSessionHasErrors('error');
    expect($order->fresh()->status)->toBe('dikonfirmasi');

    // Berurutan: dimasak -> siap -> diantar -> selesai
    $this->actingAs($staff)->patch("/staff/orders/{$order->id}/status", ['status' => 'dimasak'])->assertSessionHasNoErrors();
    expect($order->fresh()->status)->toBe('dimasak');

    $this->actingAs($staff)->patch("/staff/orders/{$order->id}/status", ['status' => 'siap'])->assertSessionHasNoErrors();
    expect($order->fresh()->status)->toBe('siap');

    $this->actingAs($staff)->patch("/staff/orders/{$order->id}/status", ['status' => 'diantar'])->assertSessionHasNoErrors();
    $order->refresh();
    expect($order->status)->toBe('diantar');
    expect($order->delivery->staff_id)->toBe($staff->id);
    expect($order->delivery->status)->toBe('diantar');

    $this->actingAs($staff)->patch("/staff/orders/{$order->id}/status", ['status' => 'selesai'])->assertSessionHasNoErrors();
    $order->refresh();
    expect($order->status)->toBe('selesai');
    expect($order->delivery->status)->toBe('selesai');
});

test('admin dan superadmin dapat mengakses laporan penjualan dan rekap bahan baku', function () {
    Storage::fake('public');

    $superadmin = User::factory()->create(['role' => 'superadmin']);
    $admin = User::factory()->create(['role' => 'admin']);
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $staff = User::factory()->create(['role' => 'staff']);

    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $beras = Ingredient::create(['nama' => 'Beras Putih', 'satuan' => 'gram']);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Ayam',
        'harga' => 25000,
        'stok' => 50,
        'min_porsi' => 1,
        'is_active' => true,
    ]);
    $menu->ingredients()->attach($beras->id, ['takaran' => 200]);

    $date = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $order = app(OrderService::class)->createOrder($pelanggan->id, $date, [['menu_id' => $menu->id, 'jumlah' => 5]], 'Jl. Uji');
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('bukti.png'),
    ]);
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/verify", ['is_valid' => true]);

    $this->actingAs($admin)->get('/admin/reports/penjualan')->assertOk();
    $this->actingAs($superadmin)->get('/admin/reports/penjualan')->assertOk();
    $this->actingAs($admin)->get("/admin/reports/bahan-baku?tanggal={$date}")->assertOk()->assertSee('1000');
    $this->actingAs($superadmin)->get("/admin/reports/bahan-baku?tanggal={$date}")->assertOk();

    $this->actingAs($pelanggan)->get('/admin/reports/penjualan')->assertStatus(403);
    $this->actingAs($staff)->get('/admin/reports/penjualan')->assertStatus(403);
    $this->actingAs($staff)->get('/admin/reports/bahan-baku')->assertStatus(403);
    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
});

test('seeder mengisi resep bahan baku untuk semua menu dan kuota 60 hari', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);

    expect(Menu::count())->toBe(24);
    expect(Menu::doesntHave('ingredients')->count())->toBe(0);
    expect(DailyQuota::count())->toBe(60);
});
