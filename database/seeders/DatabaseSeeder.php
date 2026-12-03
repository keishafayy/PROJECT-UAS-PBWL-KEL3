<?php

namespace Database\Seeders;

use App\Models\{BusinessSetting, Category, DailyQuota, Ingredient, Menu, User};
use App\Support\MediaStorage;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;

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
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $pelangganRole = Role::firstOrCreate(['name' => 'pelanggan']);

        $superadminRole->syncPermissions(['kelola-role', 'lihat-laporan']);
        $adminRole->syncPermissions(['kelola-master-katering', 'verifikasi-pembayaran', 'lihat-laporan']);
        $staffRole->syncPermissions(['kelola-dapur-antar']);
        $pelangganRole->syncPermissions(['buat-pesanan']);

        $superadmin = User::create([
            'nama' => 'Super Admin',
            'email' => 'superadmin@catering.com',
            'password' => 'suparminjosjis',
            'role' => 'superadmin',
            'no_hp' => '081200000001',
            'is_active' => true,
        ]);
        $superadmin->assignRole($superadminRole);

        $admin = User::create([
            'nama' => 'Admin Katering',
            'email' => 'admin@catering.com',
            'password' => 'adminkece',
            'role' => 'admin',
            'no_hp' => '081200000002',
            'is_active' => true,
        ]);
        $admin->assignRole($adminRole);

        $staff = User::create([
            'nama' => 'Staff Dapur & Kurir',
            'email' => 'staff@catering.com',
            'password' => 'catering04',
            'role' => 'staff',
            'no_hp' => '081200000003',
            'is_active' => true,
        ]);
        $staff->assignRole($staffRole);

        $pelanggan = User::create([
            'nama' => 'Aku Pelanggan',
            'email' => 'pelanggan@catering.com',
            'password' => 'password',
            'role' => 'pelanggan',
            'alamat' => 'Jl. Merdeka No. 10, Gresik',
            'no_hp' => '081234567890',
            'is_active' => true,
        ]);
        $pelanggan->assignRole($pelangganRole);

        // Bahan Baku
        $ingredients = collect([
            'beras' => Ingredient::create(['nama' => 'Beras Putih', 'satuan' => 'gram']),
            'beras_ketan' => Ingredient::create(['nama' => 'Beras Ketan', 'satuan' => 'gram']),
            'ayam' => Ingredient::create(['nama' => 'Daging Ayam', 'satuan' => 'gram']),
            'sapi' => Ingredient::create(['nama' => 'Daging Sapi', 'satuan' => 'gram']),
            'telur' => Ingredient::create(['nama' => 'Telur Ayam', 'satuan' => 'butir']),
            'udang' => Ingredient::create(['nama' => 'Udang Segar', 'satuan' => 'gram']),
            'tempe' => Ingredient::create(['nama' => 'Tempe', 'satuan' => 'gram']),
            'tahu' => Ingredient::create(['nama' => 'Tahu Putih', 'satuan' => 'buah']),
            'santan' => Ingredient::create(['nama' => 'Santan Kelapa', 'satuan' => 'ml']),
            'tepung' => Ingredient::create(['nama' => 'Tepung Terigu', 'satuan' => 'gram']),
            'gula' => Ingredient::create(['nama' => 'Gula Pasir', 'satuan' => 'gram']),
            'gula_merah' => Ingredient::create(['nama' => 'Gula Merah', 'satuan' => 'gram']),
            'teh' => Ingredient::create(['nama' => 'Daun Teh Melati', 'satuan' => 'gram']),
            'jeruk' => Ingredient::create(['nama' => 'Jeruk Peras', 'satuan' => 'gram']),
            'susu' => Ingredient::create(['nama' => 'Susu Cair', 'satuan' => 'ml']),
        ]);

        // 8 Kategori Utama
        $categoriesData = [
            'nasi-box' => ['nama' => 'Nasi Box', 'deskripsi' => 'Paket nasi kotak praktis dan higienis untuk rapat, seminar, dan acara kantor.', 'foto' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=80'],
            'tumpeng' => ['nama' => 'Tumpeng', 'deskripsi' => 'Tumpeng tradisional lengkap untuk syukuran, peresmian, dan ulang tahun.', 'foto' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?auto=format&fit=crop&w=800&q=80'],
            'prasmanan' => ['nama' => 'Prasmanan', 'deskripsi' => 'Paket hidangan prasmanan hangat beserta peralatan saji untuk pesta dan resepsi.', 'foto' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80'],
            'snack-box' => ['nama' => 'Snack Box', 'deskripsi' => 'Kotak kudapan manis dan gurih cocok untuk coffee break dan pertemuan.', 'foto' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=800&q=80'],
            'kue-tradisional' => ['nama' => 'Kue Tradisional', 'deskripsi' => 'Aneka jajanan pasar Nusantara autentik berbahan alami.', 'foto' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&q=80'],
            'lauk-tambahan' => ['nama' => 'Lauk Tambahan', 'deskripsi' => 'Tambahan lauk pauk pendamping untuk melengkapi hidangan keluarga atau acara.', 'foto' => 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=800&q=80'],
            'minuman' => ['nama' => 'Minuman', 'deskripsi' => 'Minuman segar dan tradisional kemasan higienis untuk acara Anda.', 'foto' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=80'],
            'dessert' => ['nama' => 'Dessert', 'deskripsi' => 'Hidangan penutup manis yang menyegarkan sebagai pelengkap sajian.', 'foto' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=800&q=80'],
        ];

        $categories = [];
        foreach ($categoriesData as $slug => $catData) {
$categories[$slug] = Category::create([
                'nama' => $catData['nama'],
                'slug' => $slug,
                'deskripsi' => $catData['deskripsi'],
                'foto' => $catData['foto'],
                'is_active' => true,
            ]);
        }

        // 24 Menu (3 per kategori)
        $menusData = [
            // Nasi Box
            ['cat' => 'nasi-box', 'nama' => 'Nasi Box Ayam Bakar Madu', 'harga' => 28000, 'stok' => 120, 'min_porsi' => 10, 'deskripsi' => 'Nasi putih pulen, ayam bakar bumbu madu, tahu tempe bacem, sambal terasi, dan lalapan segar.', 'recipe' => ['beras' => 200, 'ayam' => 180, 'tempe' => 50]],
            ['cat' => 'nasi-box', 'nama' => 'Nasi Box Rendang Daging', 'harga' => 38000, 'stok' => 100, 'min_porsi' => 10, 'deskripsi' => 'Nasi putih, rendang daging sapi empuk khas Padang, daun singkong, dan sambal ijo.', 'recipe' => ['beras' => 200, 'sapi' => 150, 'santan' => 80]],
            ['cat' => 'nasi-box', 'nama' => 'Nasi Box Ayam Kremes Komplit', 'harga' => 26000, 'stok' => 150, 'min_porsi' => 10, 'deskripsi' => 'Nasi putih, ayam goreng kremes renyah, telur balado, urap sayur, dan sambal bawang.', 'recipe' => ['beras' => 200, 'ayam' => 160, 'telur' => 1]],

            // Tumpeng
            ['cat' => 'tumpeng', 'nama' => 'Tumpeng Kuning Mini (10 Porsi)', 'harga' => 350000, 'stok' => 25, 'min_porsi' => 1, 'deskripsi' => 'Nasi kuning gurih santan untuk 10 orang lengkap dengan ayam goreng, perkedel, orek tempe, dan telur rawis.', 'recipe' => ['beras' => 1500, 'ayam' => 1200, 'telur' => 5, 'santan' => 400]],
            ['cat' => 'tumpeng', 'nama' => 'Tumpeng Nusantara Agung (20 Porsi)', 'harga' => 650000, 'stok' => 20, 'min_porsi' => 1, 'deskripsi' => 'Tumpeng besar 20 porsi dengan lauk komplet: ayam ingkung suwir, empal daging, sambal goreng kentang, dan urap.', 'recipe' => ['beras' => 3000, 'ayam' => 1800, 'sapi' => 1000, 'santan' => 750]],
            ['cat' => 'tumpeng', 'nama' => 'Tumpeng Nasi Uduk Betawi (15 Porsi)', 'harga' => 480000, 'stok' => 20, 'min_porsi' => 1, 'deskripsi' => 'Tumpeng nasi uduk harum serai untuk 15 porsi dengan semur tahu telur, ayam goreng lengkuas, dan emping.', 'recipe' => ['beras' => 2200, 'ayam' => 1500, 'tahu' => 15, 'telur' => 8]],

            // Prasmanan
            ['cat' => 'prasmanan', 'nama' => 'Paket Prasmanan Hemat', 'harga' => 45000, 'stok' => 200, 'min_porsi' => 30, 'deskripsi' => 'Nasi putih, sup kimlo, ayam kecap mentega, capcay goreng, kerupuk, dan buah potong.', 'recipe' => ['beras' => 180, 'ayam' => 150]],
            ['cat' => 'prasmanan', 'nama' => 'Paket Prasmanan Spesial Nusantara', 'harga' => 65000, 'stok' => 200, 'min_porsi' => 30, 'deskripsi' => 'Nasi putih, nasi goreng kampung, soto betawi, daging lada hitam, udang asam manis, dan puding.', 'recipe' => ['beras' => 200, 'sapi' => 120, 'udang' => 80, 'santan' => 60]],
            ['cat' => 'prasmanan', 'nama' => 'Paket Prasmanan VIP Hajatan', 'harga' => 85000, 'stok' => 150, 'min_porsi' => 50, 'deskripsi' => 'Menu prasmanan premium 7 sajian utama lengkap dengan pramusaji dan dekorasi meja saji.', 'recipe' => ['beras' => 200, 'sapi' => 150, 'ayam' => 120, 'udang' => 100]],

            // Snack Box
            ['cat' => 'snack-box', 'nama' => 'Snack Box Rapat Standar (3 Kue)', 'harga' => 15000, 'stok' => 250, 'min_porsi' => 15, 'deskripsi' => 'Berisi risoles mayo, lemper ayam, kue sus fla vanila, dan air mineral gelas.', 'recipe' => ['tepung' => 80, 'ayam' => 40, 'telur' => 1]],
            ['cat' => 'snack-box', 'nama' => 'Snack Box Eksekutif (4 Kue)', 'harga' => 22000, 'stok' => 200, 'min_porsi' => 15, 'deskripsi' => 'Berisi pastel daging, kroket kentang, brownies panggang mini, buah potong, dan teh kotak.', 'recipe' => ['tepung' => 100, 'sapi' => 40, 'telur' => 1]],
            ['cat' => 'snack-box', 'nama' => 'Snack Box Pagi Sehat', 'harga' => 18000, 'stok' => 200, 'min_porsi' => 15, 'deskripsi' => 'Berisi roti gandum isi telur, bolu kukus pandan, pisang rebus wijen, dan air mineral.', 'recipe' => ['tepung' => 90, 'telur' => 1, 'gula' => 25]],

            // Kue Tradisional
            ['cat' => 'kue-tradisional', 'nama' => 'Klepon Gula Merah (Isi 5)', 'harga' => 12000, 'stok' => 180, 'min_porsi' => 20, 'deskripsi' => 'Klepon ketan kenyal berisi gula merah cair dengan taburan kelapa parut gurih.', 'recipe' => ['beras_ketan' => 100, 'gula_merah' => 40]],
            ['cat' => 'kue-tradisional', 'nama' => 'Lemper Ayam Bakar (Isi 2)', 'harga' => 10000, 'stok' => 200, 'min_porsi' => 20, 'deskripsi' => 'Ketan pulen berbumbu santan dengan isian suwiran ayam gurih dibungkus daun pisang.', 'recipe' => ['beras_ketan' => 120, 'ayam' => 50, 'santan' => 40]],
            ['cat' => 'kue-tradisional', 'nama' => 'Kue Lumpur Kentang Kismis', 'harga' => 11000, 'stok' => 180, 'min_porsi' => 20, 'deskripsi' => 'Kue tradisional lembut berbahan kentang kukus, santan, dan taburan kismis manis.', 'recipe' => ['tepung' => 50, 'santan' => 60, 'gula' => 30]],

            // Lauk Tambahan
            ['cat' => 'lauk-tambahan', 'nama' => 'Ayam Kampung Goreng Lengkuas (1 Ekor)', 'harga' => 95000, 'stok' => 50, 'min_porsi' => 2, 'deskripsi' => 'Satu ekor ayam kampung ungkep rempah lengkuas goreng siap santap plus sambal bajak.', 'recipe' => ['ayam' => 900]],
            ['cat' => 'lauk-tambahan', 'nama' => 'Empal Gepuk Daging Sapi (5 Potong)', 'harga' => 85000, 'stok' => 60, 'min_porsi' => 2, 'deskripsi' => 'Daging sapi pilihan dimasak perlahan dengan ketumbar dan gula merah hingga empuk.', 'recipe' => ['sapi' => 500, 'gula_merah' => 50]],
            ['cat' => 'lauk-tambahan', 'nama' => 'Tahu Tempe Bacem Spesial (10 Potong)', 'harga' => 30000, 'stok' => 100, 'min_porsi' => 5, 'deskripsi' => 'Paket 5 tahu dan 5 tempe bacem manis gurih dimasak dengan air kelapa dan rempah.', 'recipe' => ['tahu' => 5, 'tempe' => 250, 'gula_merah' => 40]],

            // Minuman
            ['cat' => 'minuman', 'nama' => 'Es Teh Melati Botol 350ml', 'harga' => 8000, 'stok' => 300, 'min_porsi' => 10, 'deskripsi' => 'Seduhan teh melati pilihan dengan gula murni dalam botol segel higienis.', 'recipe' => ['teh' => 10, 'gula' => 30]],
            ['cat' => 'minuman', 'nama' => 'Es Jeruk Peras Murni 350ml', 'harga' => 12000, 'stok' => 250, 'min_porsi' => 10, 'deskripsi' => 'Perasan jeruk pontianak segar tanpa pemanis buatan, kaya vitamin C.', 'recipe' => ['jeruk' => 200, 'gula' => 20]],
            ['cat' => 'minuman', 'nama' => 'Wedang Jahe Gula Aren 300ml', 'harga' => 13000, 'stok' => 180, 'min_porsi' => 10, 'deskripsi' => 'Minuman hangat tradisional jahe merah emprit dengan gula aren organik.', 'recipe' => ['gula_merah' => 35]],

            // Dessert
            ['cat' => 'dessert', 'nama' => 'Puding Cokelat Vla Vanila Cup', 'harga' => 12000, 'stok' => 220, 'min_porsi' => 10, 'deskripsi' => 'Puding cokelat lembut dengan siraman vla susu vanila dingin dalam kemasan cup.', 'recipe' => ['susu' => 120, 'gula' => 25]],
            ['cat' => 'dessert', 'nama' => 'Es Buah Segar Cup', 'harga' => 15000, 'stok' => 200, 'min_porsi' => 10, 'deskripsi' => 'Campuran buah melon, semangka, nanas, nata de coco, dan sirup cocopandan.', 'recipe' => ['gula' => 20, 'susu' => 40]],
            ['cat' => 'dessert', 'nama' => 'Salad Buah Yoghurt Keju', 'harga' => 18000, 'stok' => 180, 'min_porsi' => 10, 'deskripsi' => 'Potongan buah segar premium dengan saus yoghurt madu dan parutan keju cheddar.', 'recipe' => ['susu' => 60]],
        ];

        foreach ($menusData as $item) {
            $category = $categories[$item['cat']];
            $menu = Menu::create([
                'category_id' => $category->id,
                'nama' => $item['nama'],
                'harga' => $item['harga'],
                'stok' => $item['stok'],
                'min_porsi' => $item['min_porsi'],
                'is_active' => true,
                'foto' => $categoriesData[$item['cat']]['foto'],
                'deskripsi' => $item['deskripsi'],
            ]);

            if (! empty($item['recipe'])) {
                $attachData = [];
                foreach ($item['recipe'] as $key => $takaran) {
                    if (isset($ingredients[$key])) {
                        $attachData[$ingredients[$key]->id] = ['takaran' => $takaran];
                    }
                }
                if (! empty($attachData)) {
                    $menu->ingredients()->attach($attachData);
                }
            }
        }

        // Kuota harian 60 hari ke depan
        for ($i = 1; $i <= 60; $i++) {
            DailyQuota::create([
                'tanggal' => now()->addDays($i)->toDateString(),
                'kuota' => 30,
                'terpakai' => 0,
            ]);
        }

        BusinessSetting::create([
            'nama_usaha' => 'Katering Rasa Nusantara',
            'tagline' => 'Katering Berbasis Jadwal & Masakan Tradisional',
            'alamat' => 'Jl. Raya Nusantara No. 88, Gresik, Jawa Timur',
            'no_hp' => '0812-3456-7890',
            'email' => 'halo@rasanusantara.test',
            'rekening_bank_1' => 'Bank BCA 8830-1928-3011 a.n. Katering Rasa Nusantara',
            'rekening_bank_2' => 'Bank Mandiri 1370-0019-8273 a.n. Katering Rasa Nusantara',
        ]);
    }

    private function buildPlaceholderSvg(string $label): string
    {
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#fef3c7"/>
      <stop offset="100%" stop-color="#f59e0b"/>
    </linearGradient>
  </defs>
  <rect width="800" height="500" fill="url(#bg)"/>
  <circle cx="400" cy="205" r="85" fill="#ffffff" fill-opacity="0.35"/>
  <rect x="335" y="160" width="130" height="90" rx="16" fill="#ffffff" fill-opacity="0.88"/>
  <text x="400" y="345" font-family="sans-serif" font-size="34" font-weight="bold" fill="#78350f" text-anchor="middle">{$safeLabel}</text>
  <text x="400" y="385" font-family="sans-serif" font-size="18" fill="#92400e" text-anchor="middle">Katering Rasa Nusantara</text>
</svg>
SVG;
    }
}
