<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Role, Permission};
use Spatie\Permission\PermissionRegistrar;
use App\Models\{User, Category, Menu, Ingredient, DailyQuota};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'kelola-role',
            'kelola-master-katering',
            'verifikasi-pembayaran',
            'lihat-laporan',
            'kelola-dapur-antar',
            'buat-pesanan',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $superadminRole = Role::firstOrCreate(['name' => 'superadmin']);
        $adminRole      = Role::firstOrCreate(['name' => 'admin']);
        $staffRole      = Role::firstOrCreate(['name' => 'staff']);
        $pelangganRole  = Role::firstOrCreate(['name' => 'pelanggan']);

        $superadminRole->syncPermissions(['kelola-role', 'lihat-laporan']);
        $adminRole->syncPermissions(['kelola-master-katering', 'verifikasi-pembayaran', 'lihat-laporan']);
        $staffRole->syncPermissions(['kelola-dapur-antar']);
        $pelangganRole->syncPermissions(['buat-pesanan']);

        $superadmin = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@catering.com',
            'password' => 'suparminjosjis',
            'role' => 'superadmin',
        ]);
        $superadmin->assignRole($superadminRole);

        $admin = User::create([
            'nama' => 'Admin Katering',
            'email' => 'admin@catering.com',
            'password' => 'adminkece',
            'role' => 'admin',
        ]);
        $admin->assignRole($adminRole);

        $staff = User::create([
            'nama' => 'Staff Dapur & Kurir',
            'email' => 'staff@catering.com',
            'password' => 'catering04',
            'role' => 'staff',
        ]);
        $staff->assignRole($staffRole);

        $pelanggan = User::create([
            'nama' => 'Aku Pelanggan',
            'email' => 'pelanggan@catering.com',
            'password' => 'password',
            'role' => 'pelanggan',
            'alamat' => 'Jl. Merdeka No. 10, Gresik',
        ]);
        $pelanggan->assignRole($pelangganRole);

        $katNasi = Category::create(['nama' => 'Paket Nasi Kotak']);
        $beras = Ingredient::create(['nama' => 'Beras Putih', 'satuan' => 'gram']);
        $ayam = Ingredient::create(['nama' => 'Daging Ayam', 'satuan' => 'gram']);
        $telur = Ingredient::create(['nama' => 'Telur Ayam', 'satuan' => 'butir']);

        $menu1 = Menu::create([
            'category_id' => $katNasi->id,
            'nama' => 'Nasi Ayam Bakar Madu',
            'harga' => 25000,
            'stok' => 50,
            'deskripsi' => 'Nasi putih, ayam bakar madu, sambal, dan lalapan.',
        ]);
        $menu1->ingredients()->attach([
            $beras->id => ['takaran' => 200],
            $ayam->id => ['takaran' => 150],
        ]);

        $menu2 = Menu::create([
            'category_id' => $katNasi->id,
            'nama' => 'Nasi Campur Komplit',
            'harga' => 30000,
            'stok' => 40,
            'deskripsi' => 'Nasi putih, ayam suwir, dan telur balado.',
        ]);
        $menu2->ingredients()->attach([
            $beras->id => ['takaran' => 200],
            $ayam->id => ['takaran' => 100],
            $telur->id => ['takaran' => 1],
        ]);

        for ($i = 1; $i <= 7; $i++) {
            DailyQuota::create([
                'tanggal' => now()->addDays($i)->toDateString(),
                'kuota' => 30,
                'terpakai' => 0,
            ]);
        }
    }
}
