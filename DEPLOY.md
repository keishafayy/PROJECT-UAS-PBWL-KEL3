# Panduan Deploy ke Vercel + Supabase (PostgreSQL & Storage)

Panduan ini berisi langkah manual yang perlu Anda lakukan untuk men-deploy project **Katering Rasa Nusantara** ke **Vercel** menggunakan **Supabase PostgreSQL** dan **Supabase Storage**.

> **Catatan Pilihan Runtime:** Project ini menggunakan runtime komunitas **`vercel-php@0.7.3`** dengan entrypoint **`api/index.php`**, **`vercel.json`**, dan **`.vercelignore`**, bukan `Dockerfile`, karena Vercel adalah platform serverless (bukan host container Docker permanen). Build aset frontend dijalankan melalui `npm ci && npm run build` ke folder `public/build`, sementara permintaan PHP diproses oleh fungsi serverless `api/index.php` dengan seluruh path tulis (`/tmp`) dan log diarahkan ke `stderr`.

---

## Langkah 1: Buat Project & Database di Supabase

1. Buka [https://supabase.com](https://supabase.com) dan login/daftar.
2. Klik **New Project**, pilih Organization, isi:
   - **Name:** `katering-uas` (atau sesuai keinginan)
   - **Database Password:** buat password kuat dan simpan baik-baik
   - **Region:** pilih `Southeast Asia (Singapore)` (`ap-southeast-1`)
3. Tunggu project selesai dibuat.
4. Masuk ke **Project Settings -> Database** (atau tombol **Connect** di bagian atas):
   - Salin **Connection String** (disarankan **Session Pooler** port `5432` untuk kompatibilitas penuh dengan transaksi `lockForUpdate` Laravel + IPv4).
   - Catat nilai `DB_HOST`, `DB_PORT` (`5432`), `DB_DATABASE` (`postgres`), `DB_USERNAME`, `DB_PASSWORD`, atau langsung gunakan `DB_URL` dengan akhiran `?sslmode=require`.
   - *(Jika memakai Transaction Pooler port `6543`, set `DB_PGSQL_EMULATE_PREPARES=true`).*

---

## Langkah 2: Buat Bucket & S3 Access Keys di Supabase Storage

1. Di dashboard project Supabase, buka menu **Storage**.
2. Klik **New bucket**:
   - **Name:** `catering-media`
   - Centang **Public bucket** (`ON`) agar foto menu, kategori, dan bukti bayar dapat diakses via URL publik.
   - Klik **Create bucket**.
3. Buka **Project Settings -> Storage** (gulir ke bagian **S3 Connection** / **S3 Access Keys**):
   - Catat **Endpoint**, misalnya:
     `https://<project-ref>.supabase.co/storage/v1/s3`
   - Catat **Region**, misalnya `ap-southeast-1`.
   - Klik **New access key** untuk membuat **Access Key ID** (`SUPABASE_S3_KEY`) dan **Secret Access Key** (`SUPABASE_S3_SECRET`). Simpan kedua nilai ini!
4. Susun URL publik bucket (`SUPABASE_STORAGE_URL`):
   `https://<project-ref>.supabase.co/storage/v1/object/public/catering-media`

---

## Langkah 3: Jalankan Migrasi & Seeder ke Supabase dari Komputer Lokal

> **Penting:** Vercel menjalankan aplikasi secara serverless dan tidak menjalankan `migrate` otomatis saat request masuk. Jalankan migrasi & seeder ke database Supabase dari terminal PowerShell lokal Anda (pastikan ekstensi `pdo_pgsql` aktif di PHP Laragon Anda).

1. Buat salinan file environment sementara atau jalankan perintah artisan dengan override koneksi ke Supabase PostgreSQL (jangan ubah `.env` lokal SQLite jika masih dipakai untuk dev, atau backup dulu):

   ```powershell
   # Contoh menjalankan migrasi & seeder langsung ke Supabase (isi <...> sesuai kredensial Supabase Anda)
   $env:DB_CONNECTION="pgsql"
   $env:DB_URL="postgresql://postgres.<project-ref>:<PASSWORD>@aws-0-ap-southeast-1.pooler.supabase.com:5432/postgres?sslmode=require"
   $env:DB_SSLMODE="require"
   $env:FILESYSTEM_DISK="supabase"
   $env:SUPABASE_S3_KEY="<ACCESS_KEY_ID>"
   $env:SUPABASE_S3_SECRET="<SECRET_ACCESS_KEY>"
   $env:SUPABASE_S3_REGION="ap-southeast-1"
   $env:SUPABASE_STORAGE_BUCKET="catering-media"
   $env:SUPABASE_S3_ENDPOINT="https://<project-ref>.supabase.co/storage/v1/s3"
   $env:SUPABASE_STORAGE_URL="https://<project-ref>.supabase.co/storage/v1/object/public/catering-media"

   php artisan migrate --force
   php artisan db:seed --force
   ```

2. Setelah selesai, bersihkan variabel sementara di sesi PowerShell tersebut (`Remove-Item Env:DB_CONNECTION, Env:DB_URL, ...` atau tutup terminal) agar `.env` lokal Anda tetap memakai SQLite.
3. Periksa di Dashboard Supabase:
   - **Table Editor:** pastikan tabel `users`, `categories`, `menus`, `daily_quotas`, `orders`, `payments`, `deliveries`, `activity_logs`, `business_settings`, dll. sudah terisi.
   - **Storage -> `catering-media`:** pastikan folder `placeholders/` sudah berisi 8 gambar SVG kategori.

---

## Langkah 4: Generate `APP_KEY` untuk Production

Jalankan perintah berikut di terminal lokal untuk menghasilkan key baru tanpa menulis ke `.env`:

```powershell
php artisan key:generate --show
```

Salin hasil `base64:...` tersebut untuk diisi pada `APP_KEY` di Vercel.

---

## Langkah 5: Deploy ke Vercel & Isi Environment Variables

1. Pastikan kode sudah Anda push ke repository GitHub Anda sendiri (jika sudah siap).
2. Buka [https://vercel.com](https://vercel.com) -> **Add New -> Project** -> pilih repository project ini.
3. Pada pengaturan Build:
   - Konfigurasi sudah terbaca otomatis dari `vercel.json` (`buildCommand`: `npm ci && npm run build`, `outputDirectory`: `public`).
4. Sebelum atau sesudah deploy pertama, buka **Project Settings -> Environment Variables**, lalu tambahkan seluruh variabel dari `.env.production.example`:
   - `APP_NAME` = `"Katering Rasa Nusantara"`
   - `APP_ENV` = `production`
   - `APP_KEY` = `base64:...` (dari Langkah 4)
   - `APP_DEBUG` = `false`
   - `APP_URL` = `https://<domain-vercel-anda>.vercel.app`
   - `LOG_CHANNEL` = `stderr`
   - `VIEW_COMPILED_PATH` = `/tmp/views`
   - `DB_CONNECTION` = `pgsql`
   - `DB_URL` = `postgresql://...` (atau isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
   - `DB_SSLMODE` = `require`
   - `SESSION_DRIVER` = `cookie` (atau `database`)
   - `SESSION_SECURE_COOKIE` = `true`
   - `CACHE_STORE` = `database`
   - `FILESYSTEM_DISK` = `supabase`
   - `SUPABASE_S3_KEY`, `SUPABASE_S3_SECRET`, `SUPABASE_S3_REGION`, `SUPABASE_STORAGE_BUCKET`, `SUPABASE_S3_ENDPOINT`, `SUPABASE_STORAGE_URL`
   - *(Opsional jika perlu)* isi juga `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT=true`.
5. Klik **Deploy** (atau **Redeploy** setelah mengisi semua Environment Variables).

---

## Langkah 6: Verifikasi Setelah Deploy

1. Buka `https://<domain-vercel-anda>.vercel.app`:
   - Pastikan halaman landing dan `/katalog` tampil rapi dengan styling Tailwind & aset Vite (`https://...`), dan gambar placeholder termuat dari URL Supabase Storage.
2. Login menggunakan salah satu akun demo seeder:
   - Admin: `admin@catering.com` / `adminkece`
   - Pelanggan: `pelanggan@catering.com` / `password`
   - Staff: `staff@catering.com` / `catering04`
   - Superadmin: `superadmin@catering.com` / `suparminjosjis`
3. Uji upload foto menu (Admin) dan upload bukti bayar (Pelanggan), lalu cek bucket `catering-media` di Supabase Storage untuk memastikan file tersimpan dan tampil di browser.

---

## Catatan Development Lokal (SQLite)

Pengembangan lokal di Windows + Laragon tetap menggunakan `.env` bawaan (`DB_CONNECTION=sqlite`, `FILESYSTEM_DISK=public`) dan tidak terpengaruh oleh konfigurasi produksi Vercel/Supabase.
