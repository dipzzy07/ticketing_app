# BengTix

BengTix adalah aplikasi pemesanan tiket event berbasis Laravel 12 dan Blade. Pengguna dapat melihat event, memilih tiket, menentukan jumlah, memilih metode pembayaran, dan melihat riwayat pesanan. Akun admin dapat mengelola kategori, event, poster, tipe tiket, harga, stok, dan metode pembayaran.

> BengTix saat ini mencatat pilihan metode pembayaran pada pesanan, tetapi **belum terintegrasi dengan payment gateway atau memverifikasi pembayaran secara otomatis**.

## Daftar isi

- [Fitur](#fitur)
- [Persyaratan](#persyaratan)
- [Instalasi untuk pengembang](#instalasi-untuk-pengembang)
- [Tutorial database](#tutorial-database)
- [Menjalankan aplikasi](#menjalankan-aplikasi)
- [Penggunaan oleh orang lain](#penggunaan-oleh-orang-lain)
- [Akun demo](#akun-demo)
- [Pengembangan dan pengujian](#pengembangan-dan-pengujian)
- [Pemecahan masalah](#pemecahan-masalah)

## Fitur

- Registrasi dan login pengguna.
- Pencarian dan penyaringan event berdasarkan kategori.
- Pemilihan tipe tiket, jumlah pembelian, dan ringkasan pesanan.
- Riwayat pembelian untuk pengguna.
- Manajemen kategori, event, tiket, tipe tiket, dan metode pembayaran untuk admin.
- Pengurangan stok ketika pesanan dibuat.
- Data contoh untuk mencoba aplikasi dengan cepat.

## Persyaratan

| Perangkat | Versi atau keterangan |
| --- | --- |
| PHP | 8.4.1 atau lebih baru dalam seri 8.x |
| Composer | 2.x |
| Node.js dan npm | Direkomendasikan Node.js 22.12+ atau Node.js 20.19+ |
| Database | SQLite atau MySQL/MariaDB |
| Git | Diperlukan untuk metode clone |

Periksa versi dan ekstensi yang tersedia:

```sh
php -v
composer --version
node -v
npm -v
php -m
```

Ekstensi PHP yang umumnya diperlukan meliputi `fileinfo`, `mbstring`, `openssl`, dan `PDO`. Aktifkan `pdo_sqlite` untuk SQLite atau `pdo_mysql` untuk MySQL. Pengujian PHPUnit membutuhkan `pdo_sqlite`.

Di Windows, Laragon atau terminal dengan PHP yang sudah ditambahkan ke `PATH` dapat digunakan. Pastikan perintah `php` menunjuk ke PHP yang konfigurasi ekstensinya sudah diperiksa.

## Instalasi untuk pengembang

### 1. Ambil sumber proyek

Clone dari GitHub:

```sh
git clone https://github.com/1manueltp/ticketing_app.git
cd ticketing_app
```

Atau unduh **Download ZIP**, ekstrak arsip, lalu buka terminal pada folder yang berisi `artisan`, `composer.json`, dan `package.json`.

### 2. Pasang dependensi

```sh
composer install
npm ci
```

Jika `npm ci` gagal karena `package-lock.json` tidak tersedia atau tidak sinkron, gunakan `npm install`.

### 3. Buat konfigurasi lokal

Salin `.env.example` ke `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux, macOS, atau Git Bash:

```sh
cp .env.example .env
```

Kemudian buat kunci aplikasi:

```sh
php artisan key:generate
```

Jangan mengunggah `.env` atau membagikan `APP_KEY`. Sesuaikan nama dan URL aplikasi jika diperlukan:

```dotenv
APP_NAME=BengTix
APP_URL=http://127.0.0.1:8000
```

Nilai bawaan `.env.example` saat ini menggunakan SQLite. Untuk membuat `.env` di instalasi baru, lintas-platform dapat menjalankan skrip Composer berikut setelah dependensi terpasang:

```sh
composer setup
```

`composer setup` menyiapkan `.env`, file SQLite, kunci aplikasi, migration, data contoh, dependensi frontend, dan aset produksi. Skrip ini dapat mengganti kunci aplikasi pada instalasi lama; pertahankan `.env` lama jika database atau sesi sudah digunakan.

## Tutorial database

### Pilihan A: SQLite

Pastikan `.env` menggunakan koneksi SQLite:

```dotenv
DB_CONNECTION=sqlite
```

Baris `DB_DATABASE` sebaiknya dikomentari atau tidak diatur. Laravel kemudian memakai `database/database.sqlite`.

Buat file database:

```sh
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Kemudian jalankan migration dan seeder:

```sh
php artisan migrate --seed
```

Untuk memeriksa koneksi dan tabel:

```sh
php artisan migrate:status
php artisan tinker
# Di prompt tinker: DB::connection()->getDatabaseName();
```

SQLite tidak memerlukan host, port, username, atau password database.

### Pilihan B: MySQL atau MariaDB

Buat database kosong dari HeidiSQL, phpMyAdmin, MySQL CLI, atau Laragon.

Contoh SQL:

```sql
CREATE DATABASE ticketing_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Sesuaikan blok database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticketing_app
DB_USERNAME=root
DB_PASSWORD=
```

Hapus atau ubah kredensial SQLite dari `.env`. `DB_PASSWORD=` hanya valid bila akun MySQL benar-benar tanpa kata sandi. Bersihkan cache konfigurasi, lalu jalankan:

```sh
php artisan config:clear
php artisan migrate --seed
```

Jika database sudah berisi tabel dari versi lama, jangan jalankan `migrate:fresh` sebelum mencadangkan data. Untuk memperbarui struktur:

```sh
php artisan migrate
```

Untuk menambahkan variasi tiket yang dibutuhkan pada event lama:

```sh
php artisan db:seed --class=VariasiTiketSeeder
```

### Pemeriksaan dan pengelolaan data

- `php artisan migrate:status` menampilkan migration yang sudah dijalankan.
- `php artisan db:seed` menjalankan semua seeder pada database aktif.
- `php artisan migrate:fresh --seed` menghapus seluruh tabel lalu membuat dan mengisi ulang database. Gunakan hanya pada database lokal yang boleh dibuang.
- Untuk cadangan MySQL, gunakan alat seperti mysqldump atau fitur ekspor HeidiSQL/phpMyAdmin.
- Untuk cadangan SQLite, salin file `database/database.sqlite` setelah aplikasi dihentikan.

Database dan poster yang diunggah pada komputer pengembang tidak otomatis menjadi milik pengguna lain yang meng-clone repository. Setiap pengguna perlu menjalankan migration/seeder dan mengunggah poster sendiri.

## Menjalankan aplikasi

Bangun aset frontend dan jalankan server:

```sh
npm run build
php artisan serve
```

Buka <http://127.0.0.1:8000>. Untuk pengembangan aset secara langsung, jalankan di terminal terpisah:

```sh
npm run dev
```

Tetap buka aplikasi melalui URL Laravel (umumnya port 8000), bukan URL Vite.

Alternatif untuk Windows:

```sh
composer dev:windows
```

Perintah tersebut menjalankan server Laravel, antrean, dan Vite secara bersamaan.

## Penggunaan oleh orang lain

Bagikan repository atau arsip proyek, bukan folder instalasi lokal yang berisi rahasia. Pengguna lain sebaiknya memakai alur berikut:

1. Unduh repository/ZIP atau jalankan `git clone`.
2. Masuk ke folder proyek.
3. Pasang PHP, Composer, Node.js/npm, dan database yang dipilih.
4. Jalankan `composer install` dan `npm ci`.
5. Salin `.env.example` menjadi `.env`.
6. Jalankan `php artisan key:generate`.
7. Buat database SQLite atau MySQL.
8. Isi konfigurasi database di `.env`.
9. Jalankan `php artisan migrate --seed`.
10. Jalankan `npm run build` dan `php artisan serve`.

Untuk berkolaborasi melalui Git, setiap pengguna harus membuat `.env` sendiri. Jangan commit `.env`, kredensial, file database pribadi, `vendor/`, `node_modules/`, atau poster/data pribadi yang tidak dimaksudkan sebagai aset proyek. Pastikan `.gitignore` proyek mencakup hal tersebut.

Untuk mencoba snapshot ZIP tanpa Git:

```text
ekstrak ZIP -> buka folder proyek -> ikuti langkah 1-10 di atas
```

Pada server produksi, `public/` harus menjadi document root atau aplikasi perlu dikonfigurasi sebagai Laravel melalui web server. Tambahan minimum untuk deployment meliputi `.env` produksi, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` yang benar, kunci aplikasi yang aman, database produksi, izin tulis `storage/` dan `bootstrap/cache/`, serta:

```sh
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Sesuaikan konfigurasi Nginx/Apache dan tulis izin folder dengan praktik server yang digunakan. Jangan jalankan seeder produksi yang berisi akun demo atau kata sandi umum.

## Akun demo

| Peran | Email | Kata sandi | Lokasi |
| --- | --- | --- | --- |
| Admin | `admin@gmail.com` | `password` | `/admin` |
| Pembeli | `user@gmail.com` | `password` | `/` |

Gunakan akun demo hanya pada lingkungan lokal atau data percobaan. Seeder tidak menjamin kata sandi akun lama di-reset pada seed berulang.

Alur coba singkat:

1. Masuk sebagai pembeli.
2. Buka event dan pilih tipe serta jumlah tiket.
3. Pilih metode pembayaran pada proses checkout.
4. Konfirmasi pesanan dan buka riwayat pembelian.
5. Masuk sebagai admin untuk melihat riwayat dan mengelola event/tiket.

## Pengembangan dan pengujian

Untuk pengembangan frontend:

```sh
php artisan serve
npm run dev
```

Untuk memperbarui aplikasi hasil clone:

```sh
git pull --ff-only
composer install
npm ci
php artisan migrate
npm run build
```

Cadangkan database dan poster sebelum memperbarui bila berisi data penting.

Konfigurasi pengujian menggunakan SQLite di memori. Jalankan:

```sh
composer test
```

Jika SQLite terpasang tetapi tidak aktif pada PHP CLI:

```sh
php -d extension=pdo_sqlite vendor/bin/phpunit
```

## Pemecahan masalah

| Gejala | Langkah |
| --- | --- |
| Composer menolak versi PHP | Jalankan `php -v` dan `php --ini`, lalu gunakan PHP yang memenuhi persyaratan. |
| `could not find driver` | Aktifkan `pdo_sqlite` atau `pdo_mysql` pada `php.ini` CLI; jalankan ulang terminal/server dan cek `php -m`. |
| MySQL menolak koneksi | Pastikan service aktif, periksa host/port/nama database/user/password, lalu jalankan `php artisan config:clear`. |
| Tabel belum tersedia | Jalankan `php artisan migrate:status` dan `php artisan migrate --seed`. |
| `No application encryption key` | Jalankan `php artisan key:generate`. |
| `Vite manifest not found` | Jalankan `npm ci` dan `npm run build` pada folder proyek. |
| Port 8000 dipakai | Jalankan `php artisan serve --port=8001`, sesuaikan `APP_URL`, lalu buka port tersebut. |
| Poster gagal diunggah | Pastikan folder tujuan dapat ditulis, ukuran/format sesuai validasi aplikasi, dan `php artisan storage:link` dijalankan jika poster menggunakan storage publik. |

Hindari `php artisan migrate:fresh` pada database penting. Perintah tersebut menghapus semua tabel sebelum membuatnya kembali.
