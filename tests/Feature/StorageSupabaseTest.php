<?php

use App\Models\{Category, DailyQuota, Menu, User};
use App\Services\OrderService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('upload foto kategori, menu, dan bukti bayar mengikuti disk supabase yang dikonfigurasi', function () {
    config([
        'filesystems.default' => 'supabase',
        'filesystems.disks.supabase.url' => 'https://example.supabase.co/storage/v1/object/public/catering',
    ]);
    Storage::fake('supabase');

    $admin = User::factory()->create(['role' => 'admin']);
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);

    // Upload foto kategori ke disk supabase
    $this->actingAs($admin)->post('/admin/categories', [
        'nama' => 'Kategori Supabase',
        'deskripsi' => 'Uji disk S3',
        'is_active' => true,
        'foto' => UploadedFile::fake()->image('kat.png', 200, 200),
    ])->assertRedirect('/admin/categories');

    $category = Category::where('nama', 'Kategori Supabase')->firstOrFail();
    Storage::disk('supabase')->assertExists($category->foto);
    expect($category->foto_url)->toContain($category->foto);

    // Upload foto menu ke disk supabase
    $this->actingAs($admin)->post('/admin/menus', [
        'category_id' => $category->id,
        'nama' => 'Menu Supabase',
        'harga' => 30000,
        'stok' => 20,
        'min_porsi' => 1,
        'is_active' => true,
        'foto' => UploadedFile::fake()->image('menu1.jpg', 200, 200),
    ])->assertRedirect('/admin/menus');

    $menu = Menu::where('nama', 'Menu Supabase')->firstOrFail();
    $oldMenuFoto = $menu->foto;
    Storage::disk('supabase')->assertExists($oldMenuFoto);
    expect($menu->foto_url)->toContain($oldMenuFoto);

    // Ganti foto menu -> foto lama terhapus dari disk supabase
    $this->actingAs($admin)->post("/admin/menus/{$menu->id}", [
        '_method' => 'put',
        'category_id' => $category->id,
        'nama' => 'Menu Supabase',
        'harga' => 30000,
        'stok' => 20,
        'min_porsi' => 1,
        'is_active' => true,
        'foto' => UploadedFile::fake()->image('menu2.png', 200, 200),
    ])->assertRedirect('/admin/menus');

    $menu->refresh();
    Storage::disk('supabase')->assertMissing($oldMenuFoto);
    Storage::disk('supabase')->assertExists($menu->foto);

    // Upload bukti bayar ke disk supabase
    $date = now()->addDays(2)->toDateString();
    DailyQuota::create(['tanggal' => $date, 'kuota' => 5, 'terpakai' => 0]);

    $order = app(OrderService::class)->createOrder(
        $pelanggan->id,
        $date,
        [['menu_id' => $menu->id, 'jumlah' => 2]],
        'Jl. Supabase No. 1'
    );

    $this->actingAs($pelanggan)->post("/orders/{$order->id}/payment", [
        'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg', 200, 200),
    ])->assertRedirect();

    $order->refresh();
    Storage::disk('supabase')->assertExists($order->payment->bukti_bayar);
    expect($order->payment->bukti_bayar_url)->toContain($order->payment->bukti_bayar);
});

test('seeder menyimpan gambar placeholder ke disk yang dikonfigurasi', function () {
    config(['filesystems.default' => 'supabase']);
    Storage::fake('supabase');

    $this->seed(DatabaseSeeder::class);

    Storage::disk('supabase')->assertExists('placeholders/nasi-box.svg');
    Storage::disk('supabase')->assertExists('placeholders/dessert.svg');
});
