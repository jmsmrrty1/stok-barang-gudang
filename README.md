# Stok Barang Gudang

Aplikasi manajemen persediaan barang gudang berbasis **PHP 8** dan **MySQLi** untuk mencatat, memantau, dan melaporkan keluar-masuk stok barang secara terstruktur dan aman.

---

## Fitur Utama

- **Dashboard Ringkas**: Menampilkan total data barang, transaksi masuk/keluar, master data, serta daftar barang yang stoknya mencapai batas minimum.
- **Manajemen Master Data**: Pengelolaan data barang (beserta unggah foto), jenis barang, dan satuan barang.
- **Transaksi Barang Masuk & Keluar**: Pencatatan transaksi dengan kode otomatis (`FOR UPDATE`) dan pembaruan stok otomatis melalui trigger database serta validasi stok agar tidak minus.
- **Laporan & Ekspor**: Filter laporan stok (seluruh/minimum), barang masuk, dan barang keluar berdasarkan rentang tanggal, lengkap dengan cetak **PDF** (**Dompdf 3.1.6**, terisolasi di `vendor/` & kompatibel penuh PHP 8.5) dan ekspor **CSV UTF-8** yang terlindungi dari *CSV formula injection*.
- **Manajemen User & Hak Akses (RBAC)**:
  - **Administrator**: Akses penuh ke seluruh fitur, termasuk manajemen user.
  - **Admin Gudang**: Mengelola master barang, jenis, satuan, transaksi barang masuk/keluar, dan laporan.
  - **Kepala Gudang**: Akses dashboard dan seluruh laporan (stok, barang masuk, barang keluar).

---

## Persyaratan Sistem

- **PHP 8.1+** (misalnya melalui XAMPP) dengan ekstensi `mysqli`, `fileinfo`, `mbstring`, dan `dom` aktif
- **MySQL / MariaDB** dengan dukungan `InnoDB` dan collation `utf8mb4_unicode_ci`
- **Apache** dengan `mod_rewrite` aktif (untuk aturan pada [`.htaccess`](.htaccess))

---

## Cara Instalasi

1. **Siapkan Server Lokal**
   Jalankan **Apache** dan **MySQL** (misalnya melalui XAMPP), lalu salin folder proyek ini ke direktori web root (contoh: `C:\xampp\htdocs\gudang`).
   > File [`.htaccess`](.htaccess) sudah mendeteksi prefix `/gudang/`, `/stok-barang-gudang/`, atau root `/` secara otomatis, sekaligus melindungi folder `config/`, `database/`, `helper/`, dan `vendor/` bahkan tanpa `mod_rewrite`.

2. **Buat & Import Database**
   - Buka phpMyAdmin (atau klien MySQL lainnya) dan buat database baru bernama `gudang` dengan collation `utf8mb4_unicode_ci`.
   - Import file [`database/gudang.sql`](database/gudang.sql) ke dalam database `gudang`.

3. **Konfigurasi Koneksi**
   Periksa pengaturan host, username, password, dan nama database di [`config/database.php`](config/database.php). Secara default menggunakan host `localhost`, user `root`, tanpa password, dan database `gudang`.

4. **Jalankan Aplikasi**
   Buka browser dan akses `http://localhost/gudang`.

---

## Akun Bawaan Awal

Gunakan salah satu akun berikut untuk masuk pertama kali:

| Hak Akses     | Username        | Password |
| ------------- | --------------- | -------- |
| Administrator | `administrator` | `123`    |
| Admin Gudang  | `admin gudang`  | `123`    |
| Kepala Gudang | `kepala gudang` | `123`    |

> **Catatan Keamanan:** Segera ganti password seluruh akun bawaan setelah login pertama melalui menu **Ubah Password** (minimal 6 karakter). Untuk lingkungan produksi, pastikan juga mengatur password database yang kuat di [`config/database.php`](config/database.php).
