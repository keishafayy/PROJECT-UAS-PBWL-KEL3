<?php

use App\Models\{Category, DailyQuota, Menu, Order, User};
use App\Services\OrderService;

test('endpoint api quotas mengembalikan status per tanggal untuk satu bulan', function () {
    $tomorrow = now()->addDay()->toDateString();
    $bulan = now()->addDay()->format('Y-m');

    DailyQuota::create(['tanggal' => $tomorrow, 'kuota' => 5, 'terpakai' => 2]);

    $response = $this->getJson("/data/kuota?bulan={$bulan}");

    $response->assertOk()
        ->assertJsonPath('bulan', $bulan);

    $days = collect($response->json('days'));
    $targetDay = $days->firstWhere('tanggal', $tomorrow);

    expect($targetDay)->not->toBeNull();
    expect($targetDay['sisa'])->toBe(3);
    expect($targetDay['status'])->toBe('tersedia');
    expect($targetDay['is_available'])->toBeTrue();
});

test('checkout membuat order dengan kode invoice unik dan menolak kuota penuh', function () {
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Ayam',
        'harga' => 25000,
        'stok' => 50,
        'min_porsi' => 5,
        'is_active' => true,
    ]);

    $fullDate = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $fullDate, 'kuota' => 2, 'terpakai' => 2]);

    $this->actingAs($pelanggan)->post('/orders', [
        'tanggal_kirim' => $fullDate,
        'alamat_pengiriman' => 'Jl. Mawar No. 1',
        'items' => [['menu_id' => $menu->id, 'jumlah' => 5]],
    ])->assertSessionHasErrors('error');

    expect(Order::count())->toBe(0);

    $openDate = now()->addDays(3)->toDateString();
    DailyQuota::create(['tanggal' => $openDate, 'kuota' => 5, 'terpakai' => 0]);

    $this->actingAs($pelanggan)->post('/orders', [
        'tanggal_kirim' => $openDate,
        'alamat_pengiriman' => 'Jl. Mawar No. 1',
        'catatan' => 'Antar jam 11 siang',
        'items' => [['menu_id' => $menu->id, 'jumlah' => 10]],
    ])->assertRedirect();

    $order = Order::first();
    expect($order)->not->toBeNull();
    expect($order->kode_invoice)->toStartWith('INV-' . now()->format('Ymd') . '-');
    expect($order->catatan)->toBe('Antar jam 11 siang');
    expect((float) $order->total)->toBe(250000.0);
});

test('pesanan bersamaan untuk slot kuota terakhir tidak melewati kuota', function () {
    $user1 = User::factory()->create(['role' => 'pelanggan']);
    $user2 = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Rendang',
        'harga' => 35000,
        'stok' => 100,
        'min_porsi' => 1,
        'is_active' => true,
    ]);

    $date = now()->addDays(4)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 1, 'terpakai' => 0]);

    $service = app(OrderService::class);
    $firstOrder = $service->createOrder($user1->id, $date, [['menu_id' => $menu->id, 'jumlah' => 2]], 'Jl. Pertama');
    expect($firstOrder->id)->not->toBeNull();

    expect(fn () => $service->createOrder($user2->id, $date, [['menu_id' => $menu->id, 'jumlah' => 2]], 'Jl. Kedua'))
        ->toThrow(Exception::class, 'Kuota pemesanan untuk tanggal ini sudah penuh.');

    expect(Order::whereDate('tanggal_kirim', $date)->count())->toBe(1);
});

test('pelanggan A tidak bisa membuka, mengunggah pembayaran, atau membatalkan pesanan pelanggan B', function () {
    $pelangganA = User::factory()->create(['role' => 'pelanggan']);
    $pelangganB = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Ayam',
        'harga' => 25000,
        'stok' => 50,
        'min_porsi' => 1,
        'is_active' => true,
    ]);

    $date = now()->addDays(5)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $orderB = app(OrderService::class)->createOrder(
        $pelangganB->id,
        $date,
        [['menu_id' => $menu->id, 'jumlah' => 2]],
        'Jl. Pelanggan B'
    );

    $this->actingAs($pelangganA)->get("/orders/{$orderB->id}")->assertStatus(403);
    $this->actingAs($pelangganA)->post("/orders/{$orderB->id}/cancel")->assertStatus(403);
    $this->actingAs($pelangganA)->getJson("/data/pesanan/{$orderB->id}/status")->assertStatus(403);
});

test('pesanan melebihi stok menu atau tanggal lewat ditolak', function () {
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Terbatas',
        'harga' => 25000,
        'stok' => 5,
        'min_porsi' => 1,
        'is_active' => true,
    ]);

    $date = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $this->actingAs($pelanggan)->post('/orders', [
        'tanggal_kirim' => $date,
        'alamat_pengiriman' => 'Jl. Mawar No. 1',
        'items' => [['menu_id' => $menu->id, 'jumlah' => 10]],
    ])->assertSessionHasErrors('error');

    $this->actingAs($pelanggan)->post('/orders', [
        'tanggal_kirim' => now()->subDay()->toDateString(),
        'alamat_pengiriman' => 'Jl. Mawar No. 1',
        'items' => [['menu_id' => $menu->id, 'jumlah' => 2]],
    ])->assertSessionHasErrors('tanggal_kirim');
});
