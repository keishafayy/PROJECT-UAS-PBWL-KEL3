# Katering Rasa Nusantara — Website Pemesanan Katering Berbasis Jadwal

Aplikasi web pemesanan katering terjadwal menggunakan **Laravel 13**, **Inertia.js + Vue 3**, **Tailwind CSS**, dan **SQLite** (untuk development).

> **Catatan Mode Simulasi**: Fitur pembayaran pada proyek ini bersifat **simulasi untuk keperluan tugas** (menggunakan rekening bank fiktif dan upload bukti gambar lokal). Tidak ada transaksi pembayaran nyata.

---

## Fitur Utama per Role

1. **Superadmin**
   - Dashboard ringkasan pengguna & aktivitas sistem
   - Kelola akun pengguna (tambah, ubah role, aktifkan/nonaktifkan, hapus)
   - Pengaturan usaha (nama usaha, alamat, kontak, rekening simulasi untuk struk)
   - Log aktivitas sistem
   - Akses penuh laporan penjualan & rekap bahan baku
2. **Admin**
   - Dashboard harian (pesanan hari ini, menunggu verifikasi, kuota terpakai)
   - CRUD kategori, menu (foto, harga, stok, minimal porsi, resep bahan), bahan baku, dan akun staff
   - Pengaturan kuota harian melalui tampilan kalender
   - Verifikasi bukti bayar (Terima/Lunas atau Tolak wajib alasan) & pembatalan manual (mengembalikan stok dan kuota)
   - Laporan penjualan harian, bulanan, grafik menu terlaris, dan rekap kebutuhan bahan baku per tanggal
3. **Staff (Dapur & Kurir)**
   - Dashboard operasional harian
   - Daftar masak per tanggal (dikelompokkan per menu beserta total porsi)
   - Papan antrean status berurutan (`dimasak -> siap -> diantar -> selesai`, tidak boleh loncat)
   - Daftar pengantaran lengkap dengan alamat, nomor HP pelanggan, dan cetak struk
4. **Pelanggan**
   - Landing page, katalog menu dengan filter kategori & pencarian, dan detail menu
   - Kalender ketersediaan kuota per bulan (tanggal penuh/lewat otomatis terkunci)
   - Keranjang, checkout (`kode_invoice` `INV-YYYYMMDD-0001`), upload bukti transfer simulasi
   - Riwayat pesanan, pelacakan status, dan cetak struk (`/struk/{order}`) setelah pembayaran lunas

---

## Cara Install & Menjalankan di Windows (Laragon + PowerShell)

Pastikan PHP `>= 8.3`, Composer, dan Node.js sudah terpasang. Di PowerShell Windows, gunakan `npm.cmd` (bukan `npm`).

```powershell
# 1. Masuk ke folder proyek
cd C:\laragon\www\UAS-PBWL\PROJECT-UAS-PBWL-KEL3

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Jalankan migrasi dan seeder (SQLite otomatis dibuat bila belum ada)
php artisan migrate --seed

# 6. Buat symlink storage publik untuk foto menu, kategori, dan bukti bayar
php artisan storage:link

# 7. Install dependensi frontend
npm.cmd install

# 8. Jalankan Vite dev server (atau npm.cmd run build untuk build statis)
npm.cmd run dev
```

Buka terminal PowerShell baru lalu jalankan server Laravel:

```powershell
php artisan serve
```

Akses aplikasi di browser melalui `http://127.0.0.1:8000` (atau `http://localhost:8000`).

---

## Akun Demo (4 Role)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Superadmin** | `superadmin@catering.com` | `suparminjosjis` |
| **Admin** | `admin@catering.com` | `adminkece` |
| **Staff** | `staff@catering.com` | `catering04` |
| **Pelanggan** | `pelanggan@catering.com` | `password` |

---

## Gambar Placeholder Menu & Kategori

Seeder menyertakan 8 kategori dan 24 menu dengan gambar placeholder lokal di folder:

```text
storage/app/public/placeholders/
```

Anda dapat mengganti file di folder tersebut atau mengunggah foto asli (JPG/PNG, maks 2 MB) langsung melalui halaman **Admin -> Kategori Menu** dan **Admin -> Kelola Menu**.

---

## Menjalankan Pengujian Otomatis

```powershell
php artisan test
```
