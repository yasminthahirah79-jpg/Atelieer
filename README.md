# ATELIER — BEYOND ORDINARY.

**Futuristic Organic Luxury** · Sistem manajemen aset untuk studio Beauty & Fashion.

Aplikasi terdiri dari dua bagian:

- **Public Website** — landing page immersive dengan mannequin 3D (Three.js), kain satin animasi, elemen champagne melayang, dan scrollytelling (GSAP ScrollTrigger).
- **Management System** — Laravel + MySQL: login, dashboard, aset, kategori, pencarian/filter, lokasi, kondisi, peminjaman, pengembalian, pemeliharaan, laporan inventaris, manajemen pengguna, dan hak akses (Admin / Staff / Manager).

## Teknologi

Laravel 12 (PHP ≥ 8.2) · MySQL · Bootstrap 5 · Chart.js · Three.js (r128) · GSAP + ScrollTrigger.
Pustaka frontend dimuat lewat CDN, jadi **tidak perlu Node.js / npm**. Komputer harus terhubung internet saat membuka aplikasi.

---

## Panduan Instalasi di Windows (VS Code + XAMPP + Composer)

### 1. Pasang perangkat lunak
1. **XAMPP** dengan **PHP 8.2 atau lebih baru** (apachefriends.org). Pastikan modul **Apache** dan **MySQL** ada.
2. **Composer** (getcomposer.org). Saat instalasi, arahkan ke `php.exe` milik XAMPP (`C:\xampp\php\php.exe`).
3. **Visual Studio Code**.
4. Cek di Command Prompt / terminal VS Code:
   ```
   php -v
   composer -V
   ```
   Jika `php` tidak dikenali, tambahkan `C:\xampp\php` ke *Environment Variables → Path*, lalu buka ulang terminal.

> Pengguna **Laragon** juga bisa mengikuti langkah yang sama (PHP 8.2+ dan MySQL bawaan Laragon).

### 2. Ekstrak proyek
Ekstrak `ATELIER_Project.zip`, misalnya ke `C:\projects\ATELIER`, lalu buka folder itu di VS Code (*File → Open Folder*).

### 3. Buat database
1. Jalankan **XAMPP Control Panel** → *Start* untuk **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`.
3. Klik **New**, buat database bernama **`atelier`** dengan collation `utf8mb4_unicode_ci`.

### 4. Konfigurasi `.env`
Di terminal VS Code (*Terminal → New Terminal*):
```
copy .env.example .env
```
Bawaan XAMPP sudah sesuai (`DB_USERNAME=root`, `DB_PASSWORD=` kosong). Ubah bila MySQL Anda memakai kata sandi.

### 5. Pasang dependensi PHP
```
composer install
```
(Folder `vendor` tidak disertakan di ZIP; perintah ini membuatnya.)

### 6. Buat kunci aplikasi, migrasi, dan isi data demo
```
php artisan key:generate
php artisan migrate --seed
```

### 7. Jalankan aplikasi
```
php artisan serve
```
Buka **http://127.0.0.1:8000**.

- Landing page: `http://127.0.0.1:8000/`
- Login: `http://127.0.0.1:8000/login`

---

## Akun Demo

Kata sandi semua akun: **`password`**

| Peran   | Email                  |
|---------|------------------------|
| Admin   | admin@atelier.test     |
| Manager | manager@atelier.test   |
| Staff   | staff@atelier.test     |
| Staff 2 | staff2@atelier.test    |

> Ganti kata sandi demo sebelum aplikasi dipakai di luar lingkungan latihan.

## Hak Akses (diterapkan di backend lewat middleware `role`)

| Fitur                                   | Admin | Staff | Manager |
|-----------------------------------------|:-----:|:-----:|:-------:|
| Dashboard                               | ✔ | ✔ | ✔ |
| Lihat daftar & detail aset              | ✔ | ✔ | ✔ |
| Tambah / ubah / hapus aset              | ✔ | – | – |
| Kategori aset                           | ✔ | – | – |
| Ajukan peminjaman                       | ✔ | ✔ | – |
| Setujui / tolak peminjaman              | ✔ | – | – |
| Pengembalian aset                       | ✔ | milik sendiri | – |
| Riwayat peminjaman                      | semua | milik sendiri | semua |
| Pemeliharaan (lihat)                    | ✔ | – | ✔ |
| Pemeliharaan (catat / selesaikan)       | ✔ | – | – |
| Laporan inventaris (cetak & CSV)        | ✔ | – | ✔ |
| Manajemen pengguna                      | ✔ | – | – |

## Alur Bisnis Singkat

- **Peminjaman:** Staff mengajukan → status *Menunggu* → Admin menyetujui (*Dipinjam*, stok tersedia berkurang) atau menolak.
- **Pengembalian:** saat dikembalikan, kondisi dicatat; jika rusak, kondisi aset ikut diperbarui; stok tersedia kembali.
- **Pemeliharaan:** mencatat perawatan mengubah status aset menjadi *Perawatan*; menyelesaikannya mengembalikan status ke *Tersedia* dan memperbarui kondisi.
- Stok tersedia = jumlah total − unit yang sedang dipinjam (dihitung dari tabel `asset_loans`).

## Struktur Proyek

```
ATELIER/
├── app/
│   ├── Http/Controllers/   Auth, Dashboard, Asset, Category, Loan, Maintenance, Report, User
│   ├── Http/Middleware/    RoleMiddleware (hak akses backend)
│   ├── Models/             User, Category, Asset, AssetLoan, MaintenanceRecord, ActivityLog
│   └── Providers/
├── bootstrap/              app.php (alias middleware), providers.php
├── config/                 app, auth, cache, database, filesystems, logging, session, view
├── database/
│   ├── migrations/         users, categories, assets, asset_loans, maintenance_records, activity_logs
│   └── seeders/            DatabaseSeeder (akun, kategori, 15 aset, peminjaman, pemeliharaan)
├── lang/id/                pesan validasi bahasa Indonesia
├── public/
│   ├── css/                brand.css (design tokens), app.css (dashboard), landing.css
│   ├── js/landing.js       Three.js + GSAP ScrollTrigger
│   └── index.php
├── resources/views/        landing, auth, dashboard, assets, categories, loans, maintenance, reports, users
├── routes/web.php
├── .env.example
└── composer.json
```

## Basis Data (MySQL)

`users` · `categories` · `assets` · `asset_loans` · `maintenance_records` · `activity_logs`

Relasi: `categories 1—N assets`, `assets 1—N asset_loans`, `users 1—N asset_loans` (peminjam & penyetuju), `assets 1—N maintenance_records`, `users 1—N activity_logs`.

## Palet Warna

Deep Olive `#343B2D` · Soft Olive `#74785C` · Butter Cream `#F4EEDC` · Warm Sand `#D6C99F` · Champagne Metal `#B9A477` · Obsidian `#22231F`

Tipografi: Cormorant Garamond (serif editorial) + DM Sans (sans-serif modern).

## Pengujian Manual (Black Box) yang Disarankan

1. Login dengan setiap akun demo; coba kata sandi salah → muncul pesan galat.
2. Admin: tambah, ubah, hapus aset; tambah kategori; coba hapus kategori yang masih punya aset (harus ditolak).
3. Staff: ajukan peminjaman → Admin setujui → stok tersedia berkurang → Staff kembalikan → stok kembali.
4. Staff membuka `/users` atau `/reports/inventory` langsung di URL → harus **403**.
5. Manager: buka dashboard & laporan; coba `/assets/create` → harus **403**.
6. Admin: catat pemeliharaan → status aset *Perawatan*; selesaikan → *Tersedia*.
7. Laporan: filter, cetak, dan ekspor CSV.
8. Landing page: scroll dari atas ke bawah, uji di layar ponsel (responsif).

## Pemecahan Masalah

| Masalah | Solusi |
|---|---|
| `php` / `composer` tidak dikenali | Tambahkan `C:\xampp\php` dan folder Composer ke *Path*, buka ulang terminal. |
| `Your PHP version ... does not satisfy` | Perbarui XAMPP ke PHP 8.2+. |
| `SQLSTATE[HY000] [1049] Unknown database` | Buat database `atelier` di phpMyAdmin. |
| `SQLSTATE[HY000] [2002] Connection refused` | Jalankan **MySQL** di XAMPP Control Panel; cek `DB_HOST`/`DB_PORT` di `.env`. |
| `No application encryption key` | Jalankan `php artisan key:generate`. |
| Halaman landing putih / tanpa 3D | Pastikan terhubung internet (Three.js & GSAP dimuat via CDN) dan browser mendukung WebGL. |
| Ingin mengulang data | `php artisan migrate:fresh --seed` (menghapus seluruh data). |
| Ekstensi PHP hilang | Di `C:\xampp\php\php.ini`, aktifkan `extension=pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, lalu restart Apache. |

## Catatan Performa 3D

- Kain dianimasikan dengan memindahkan vertex pada bidang beresolusi rendah (bukan simulasi fisika), sehingga ringan namun tetap terlihat seperti satin.
- Render berhenti otomatis saat bagian 3D tidak terlihat atau tab tidak aktif.
- Pada layar kecil jumlah segmen dikurangi; `prefers-reduced-motion` dihormati.
- Jika WebGL tidak tersedia, halaman otomatis memakai tampilan statis.
