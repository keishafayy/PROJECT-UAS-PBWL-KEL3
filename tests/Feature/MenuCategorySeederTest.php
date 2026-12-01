<?php

use App\Models\{Category, Menu, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('seeder mengisi 8 kategori, 24 menu, resep bahan, dan 4 akun demo', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Category::count())->toBe(8);
    expect(Menu::count())->toBe(24);
    expect(User::count())->toBe(4);
    expect(Menu::has('ingredients')->count())->toBeGreaterThanOrEqual(10);
});

test('halaman publik landing, katalog filter, pencarian, dan detail menu dapat diakses', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/')->assertStatus(200);
    $this->get('/katalog')->assertStatus(200);

    $category = Category::where('nama', 'Nasi Box')->first();
    $this->get('/katalog?category_id=' . $category->id . '&search=Ayam')->assertStatus(200);

    $menu = Menu::first();
    $this->get("/katalog/{$menu->id}")->assertStatus(200);
});

test('admin dapat mengunggah dan mengganti foto menu serta menghapus foto lama', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['nama' => 'Nasi Box', 'is_active' => true]);

    $file1 = UploadedFile::fake()->image('ayam1.jpg', 300, 300);

    $this->actingAs($admin)->post('/admin/menus', [
        'category_id' => $category->id,
        'nama' => 'Nasi Box Uji',
        'harga' => 25000,
        'stok' => 20,
        'min_porsi' => 5,
        'is_active' => true,
        'deskripsi' => 'Deskripsi uji',
        'foto' => $file1,
    ])->assertRedirect('/admin/menus');

    $menu = Menu::where('nama', 'Nasi Box Uji')->first();
    expect($menu)->not->toBeNull();
    expect($menu->foto)->not->toBeNull();
    Storage::disk('public')->assertExists($menu->foto);

    $oldFoto = $menu->foto;
    $file2 = UploadedFile::fake()->image('ayam2.png', 300, 300);

    $this->actingAs($admin)->post("/admin/menus/{$menu->id}", [
        '_method' => 'put',
        'category_id' => $category->id,
        'nama' => 'Nasi Box Uji Update',
        'harga' => 27000,
        'stok' => 25,
        'min_porsi' => 10,
        'is_active' => true,
        'foto' => $file2,
    ])->assertRedirect('/admin/menus');

    $menu->refresh();
    expect($menu->foto)->not->toBe($oldFoto);
    Storage::disk('public')->assertMissing($oldFoto);
    Storage::disk('public')->assertExists($menu->foto);
});
