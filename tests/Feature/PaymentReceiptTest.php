<?php

use App\Models\{Category, DailyQuota, Menu, User};
use App\Services\OrderService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('alur pembayaran simulasi: upload bukti, tolak wajib alasan, upload ulang, terima lunas, dan batal kembalikan stok serta kuota', function () {
    Storage::fake('public');

    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $admin = User::factory()->create(['role' => 'admin']);
    $staff = User::factory()->create(['role' => 'staff']);
    $otherPelanggan = User::factory()->create(['role' => 'pelanggan']);

    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Ayam Bakar',
        'harga' => 30000,
        'stok' => 50,
        'min_porsi' => 5,
        'is_active' => true,
    ]);

    $date = now()->addDays(2)->toDateString();
    $quota = DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $order = app(OrderService::class)->createOrder(
        $pelanggan->id,
        $date,
        [['menu_id' => $menu->id, 'jumlah' => 10]],
        'Jl. Merdeka 10'
    );

    expect($order->payment->status)->toBe('belum_bayar');

    // Struk belum bisa dicetak sebelum lunas
    $this->actingAs($pelanggan)->get("/struk/{$order->id}")->assertStatus(403);

    // Upload bukti bayar
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('bukti.png', 200, 200),
    ])->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('menunggu_verifikasi');
    expect($order->payment->status)->toBe('menunggu_verifikasi');

    // Tolak tanpa alasan wajib gagal validasi
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/verify", [
        'is_valid' => false,
        'catatan_penolakan' => '',
    ])->assertSessionHasErrors('catatan_penolakan');

    // Tolak dengan alasan
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/verify", [
        'is_valid' => false,
        'catatan_penolakan' => 'Nominal transfer tidak sesuai.',
    ])->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('ditolak');
    expect($order->payment->status)->toBe('ditolak');
    expect($order->payment->catatan_penolakan)->toBe('Nominal transfer tidak sesuai.');
    expect($order->payment->verified_by)->toBe($admin->id);
    expect($order->payment->verified_at)->not->toBeNull();

    // Pelanggan upload ulang
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('bukti2.jpg', 200, 200),
    ])->assertRedirect();

    expect($order->fresh()->status)->toBe('menunggu_verifikasi');

    // Admin terima pembayaran
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/verify", [
        'is_valid' => true,
    ])->assertRedirect();

    $order->refresh();
    $menu->refresh();
    $quota->refresh();

    expect($order->status)->toBe('dikonfirmasi');
    expect($order->payment->status)->toBe('lunas');
    expect($order->payment->verified_by)->toBe($admin->id);
    expect($menu->stok)->toBe(40);
    expect($quota->terpakai)->toBe(1);

    // Policy struk setelah lunas
    $this->actingAs($pelanggan)->get("/struk/{$order->id}")
        ->assertOk()
        ->assertSee('Struk contoh untuk keperluan tugas')
        ->assertSee('Transfer (simulasi)')
        ->assertSee('LUNAS');
    $this->actingAs($staff)->get("/struk/{$order->id}")->assertOk();
    $this->actingAs($admin)->get("/struk/{$order->id}")->assertOk();
    $this->actingAs($otherPelanggan)->get("/struk/{$order->id}")->assertStatus(403);

    // Pembatalan manual admin mengembalikan stok dan kuota
    $this->actingAs($admin)->post("/admin/orders/{$order->id}/cancel")->assertRedirect();

    expect($order->fresh()->status)->toBe('dibatalkan');
    expect($menu->fresh()->stok)->toBe(50);
    expect($quota->fresh()->terpakai)->toBe(0);
});

test('upload bukti bayar selain gambar atau melebihi 2 MB ditolak', function () {
    Storage::fake('public');

    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);
    $menu = Menu::create([
        'category_id' => $category->id,
        'nama' => 'Nasi Box Ayam',
        'harga' => 25000,
        'stok' => 50,
        'min_porsi' => 1,
        'is_active' => true,
    ]);

    $date = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 10, 'terpakai' => 0]);

    $order = app(OrderService::class)->createOrder(
        $pelanggan->id,
        $date,
        [['menu_id' => $menu->id, 'jumlah' => 2]],
        'Jl. Merdeka 10'
    );

    // Bukan gambar (PDF) ditolak
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->create('faktur.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors('bukti_bayar');

    // File teks ditolak
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
    ])->assertSessionHasErrors('bukti_bayar');

    // Gambar melebihi 2 MB (2048 KB) ditolak
    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('besar.jpg')->size(3000),
    ])->assertSessionHasErrors('bukti_bayar');

    expect($order->fresh()->status)->toBe('menunggu_pembayaran');
});
