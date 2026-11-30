# OpenCom — Self-Hosted E-Commerce Platform

OpenCom adalah platform *e-commerce* berbasis Laravel yang dilengkapi dengan autentikasi Google OAuth, integrasi ongkos kirim serta pelacakan resi RajaOngkir (Komerce), gerbang pembayaran *Virtual Account* otomatis, kustomisasi antarmuka tanpa kode (*no-code UI customization*), dan pencatatan audit transaksi berbasis *Blockchain Hash*.

## Tahap 1: Mendapatkan API Key RajaOngkir & Komerce Payment

1. Daftarkan akun atau masuk melalui portal resmi **Komerce / RajaOngkir** ([collaborator.komerce.id](https://collaborator.komerce.id) atau [rajaongkir.com](https://rajaongkir.com)).

2. Buka menu pengaturan **API Key / Integration** di dasbor akun Anda.

3. Aktifkan layanan **Shipping / Delivery (Cek Ongkir & Lacak Resi)** dan salin **API Key** yang diberikan untuk diisi ke `RAJAONGKIR_API_KEY`, beserta URL dasar API (`https://rajaongkir.komerce.id/api/v1`) untuk `RAJAONGKIR_BASE_URL`.

4. Aktifkan layanan **Komerce Payment Gateway**, lalu salin **Payment API Key** (`KOMERCE_PAYMENT_API_KEY`) dan **Payment Endpoint URL** (`KOMERCE_PAYMENT_URL`).

5. Tentukan kode bank tujuan pembayaran *Virtual Account* (misalnya `BCA`, `BNI`, `BRI`, atau `MANDIRI`) untuk diisi pada variabel `PAYMENT_BANK`.

## Tahap 2: Mendapatkan Kredensial Google Cloud Console (OAuth)

1. Buka [Google Cloud Console](https://console.cloud.google.com/) dan buat proyek baru (**New Project**).

2. Masuk ke menu **APIs & Services > OAuth consent screen**:

   * Pilih tipe pengguna **External**, lalu klik **Create**.

   * Isi informasi dasar aplikasi (**App name**, **User support email**, dan **Developer contact information**), lalu klik **Save and Continue** hingga selesai.

3. Masuk ke menu **APIs & Services > Credentials**:

   * Klik **+ CREATE CREDENTIALS** di bagian atas, lalu pilih **OAuth client ID**.

   * Pada bagian **Application type**, pilih **Web application** dan beri nama klien (misalnya `OpenCom Web`).

   * Klik **Create** (bagian *Authorized redirect URIs* akan diisi setelah domain hosting aktif pada Tahap 6).

4. Salin **Client ID** (`GOOGLE_CLIENT_ID`) dan **Client Secret** (`GOOGLE_CLIENT_SECRET`) yang muncul pada jendela konfirmasi.

## Tahap 3: Membuat dan Mengimpor Database di Supabase

1. Masuk ke [Supabase Dashboard](https://supabase.com/dashboard) dan klik **New Project**.

2. Isi nama proyek, atur *Database Password* (simpan kata sandi ini), pilih region terdekat (misalnya *Southeast Asia - Singapore*), lalu klik **Create new project**.

3. Setelah proyek selesai disiapkan, buka menu **SQL Editor** di bilah navigasi kiri, lalu klik **New query**.

4. Buka berkas `database/opencom_schema.sql` dari repositori ini, salin seluruh isi kode SQL di dalamnya, tempelkan ke dalam **SQL Editor** Supabase, lalu klik **Run** untuk membuat seluruh struktur tabel beserta data awal.

5. Untuk mendapatkan kredensial koneksi database, masuk ke menu **Project Settings (ikon gerigi) > Database**:

   * Gulir ke bagian **Connection string**, pilih tab **URI**, dan pastikan mode koneksi menggunakan **Session mode (Port `5432`)** (hindari port `6543` agar kompatibel penuh dengan Laravel).

   * Catat parameter `host`, `port`, `database`, `user` (format `postgres.[project-ref]`), dan `password` Anda.

## Tahap 4: Menyiapkan Data Konfigurasi

Kumpulkan seluruh kredensial dari Tahap 1 hingga Tahap 3 ke dalam format berikut sebelum melakukan instalasi di hosting:

```
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

RAJAONGKIR_API_KEY=
RAJAONGKIR_BASE_URL=

KOMERCE_PAYMENT_API_KEY=
KOMERCE_PAYMENT_URL=
PAYMENT_BANK= #pilihan bank untuk buyer untuk transfer

```

## Tahap 5: Menjalankan Proyek di Layanan Hosting

1. **Buka Terminal / SSH di Panel Hosting** (seperti menu *Terminal* pada cPanel atau *SSH Access* pada hPanel), lalu *clone* repositori ini ke direktori hosting Anda:

   ```
   git clone <url-repositori-github-anda> opencom
   cd opencom
   
   ```

2. **Instal dependensi proyek** melalui terminal hosting:

   ```
   composer install --optimize-autoloader --no-dev
   
   ```

3. **Buat dan isi berkas `.env`**:

   ```
   cp .env.example .env
   
   ```

   Buka berkas `.env` melalui *File Manager* hosting (atau perintah `nano .env`), pastikan `DB_CONNECTION=pgsql`, lalu masukkan seluruh data yang telah disiapkan pada **Tahap 4**.

4. **Generate Application Key dan tautan penyimpanan gambar**:

   ```
   php artisan key:generate
   php artisan storage:link
   
   ```

5. **Arahkan Document Root Domain ke Folder `public`**:

   * Buka menu **Domains / Addon Domains / Subdomains** di panel kontrol hosting Anda.

   * Ubah pengaturan **Document Root** domain Anda agar mengarah langsung ke folder `public` di dalam direktori proyek (contoh: `/home/username/opencom/public` atau `public_html/opencom/public`).

   * Pastikan sertifikat SSL (HTTPS) pada domain sudah diaktifkan.

## Tahap 6: Konfigurasi Domain & Redirect URI Google OAuth

Setelah domain aktif dan situs dapat diakses, lengkapi pengaturan URL pada berkas `.env` dan Google Cloud Console agar fitur *login* Google dapat berjalan:

### 1. Perbarui Berkas `.env` di Hosting

Buka kembali berkas `.env` di hosting dan isi dua variabel berikut sesuai nama domain Anda:

```
APP_URL=https://nama_domain_anda.com
GOOGLE_REDIRECT_URI=https://nama_domain_anda.com/auth/google/callback

```

Simpan perubahan, lalu jalankan perintah berikut di terminal hosting untuk memperbarui konfigurasi:

```
php artisan config:clear

```

### 2. Daftarkan Redirect URL di Google Cloud Console

1. Kembali ke [Google Cloud Console](https://console.cloud.google.com/) dan pilih proyek Anda.

2. Masuk ke menu **APIs & Services > Credentials**.

3. Klik nama kredensial **OAuth 2.0 Client IDs** yang telah dibuat pada Tahap 2.

4. Pada bagian **Authorized JavaScript origins**, klik **+ ADD URI** dan masukkan URL domain utama Anda:

   ```
   https://nama_domain_anda.com
   
   ```

5. Pada bagian **Authorized redirect URIs**, klik **+ ADD URI** dan masukkan URL *callback* yang sama persis dengan nilai `GOOGLE_REDIRECT_URI` di `.env`:

   ```
   https://nama_domain_anda.com/auth/google/callback
   
   ```

6. Klik **Save** di bagian bawah halaman.

## Akses Aplikasi

* **Halaman Toko (Pembeli):** `https://nama_domain_anda.com`

* **Dasbor Pengelola (Admin):** `https://nama_domain_anda.com/admin/login` *(gunakan kredensial akun yang tercatat pada tabel `admin` di dalam `opencom_schema.sql`)*.