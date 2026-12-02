
# Sistem Informasi Inventaris Sekolah

Aplikasi berbasis web untuk mengelola inventaris barang sekolah, mulai dari pendataan barang, pengelolaan kategori, peminjaman, pengembalian, hingga pencatatan pergerakan stok.

Aplikasi ini dikembangkan menggunakan Laravel 11 dengan dua jenis pengguna, yaitu Admin dan User.

## Daftar Isi

- [Fitur Aplikasi](#fitur-aplikasi)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Dokumen Pra-Produksi](#dokumen-pra-produksi)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Struktur Database](#struktur-database)
- [Seeder](#seeder)
- [Hak Akses Pengguna](#hak-akses-pengguna)

## Fitur Aplikasi

### 1. Autentikasi dan Pengguna
- Login dan logout.
- Pengelolaan akun pengguna.
- Pengaturan profil pengguna.
- Penggantian password.
- Foto profil pengguna.
- Pengelolaan role Admin dan User.

### 2. Dashboard
- Dashboard Admin.
- Dashboard User.
- Informasi inventaris dan aktivitas sesuai hak akses pengguna.

### 3. Manajemen Kategori
- Menambahkan kategori barang.
- Melihat daftar kategori.
- Mengubah data kategori.
- Menghapus kategori menggunakan Soft Delete.
- Melihat kategori yang telah dihapus.
- Memulihkan kategori menggunakan Restore.

### 4. Manajemen Barang
- Menambahkan data barang.
- Melihat daftar barang.
- Mengubah data barang.
- Melihat detail barang.
- Mengelola stok barang.
- Menyesuaikan stok masuk dan keluar dengan alasan.
- Melihat riwayat pergerakan stok.
- Menghapus barang menggunakan Soft Delete.
- Memulihkan barang menggunakan Restore.

### 5. Manajemen Peminjaman
- User mengajukan peminjaman barang.
- Satu pengajuan dapat berisi beberapa jenis barang.
- Admin memeriksa dan menyetujui atau menolak pengajuan.
- Admin menentukan jumlah barang yang disetujui.
- Admin mencatat penyerahan barang.
- Mendukung penyerahan barang sebagian.
- User dapat melihat riwayat dan detail peminjaman.

### 6. Manajemen Pengembalian
- Admin mencatat pengembalian barang.
- Mendukung pengembalian sebagian.
- Pencatatan kondisi barang yang dikembalikan.
- Barang dengan kondisi baik dapat menambah stok kembali.
- Barang rusak atau hilang tidak menambah stok barang layak pakai.

### 7. Riwayat dan Log Aktivitas
- Riwayat pergerakan stok barang.
- Pencatatan aktivitas pengguna dan Admin.
- Riwayat transaksi peminjaman dan pengembalian.

### 8. Soft Delete dan Restore
- Soft Delete diterapkan pada pengguna, kategori, dan barang.
- Data yang dihapus dapat dilihat melalui halaman data terhapus.
- Admin dapat memulihkan data menggunakan fitur Restore.
- Riwayat transaksi tetap dipertahankan.

## Teknologi yang Digunakan

### Backend
- PHP 8.2 atau lebih baru.
- Laravel 11.
- MySQL.

### Frontend
- Blade Template.
- Bootstrap 5.
- AdminLTE 4.
- Alpine.js.
- Bootstrap Icons.
- SweetAlert2.

### Development Tools
- Composer.
- Node.js dan NPM.
- Vite.

## Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan NPM.
- Web browser.

Aplikasi ini dikembangkan menggunakan Laragon sebagai lingkungan pengembangan lokal.

## Dokumen Pra-Produksi

Gunakan [PREPRODUCTION.md](PREPRODUCTION.md) sebagai checklist konfigurasi, pengujian, deploy, dan persetujuan sebelum aplikasi dipasang di staging atau produksi.

## Instalasi

### 1. Clone Repository

```bash
git clone <URL_REPOSITORY>
```

Masuk ke direktori proyek:

```bash
cd inventaris-sekolah
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Install Dependensi Frontend

```bash
npm install
```

### 4. Buat File Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

## Konfigurasi Database

Buat database MySQL dengan nama:

```text
db_inventaris_sekolah
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_inventaris_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

## Menjalankan Aplikasi

### 1. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database dan mengisi data awal melalui seeder aplikasi.

### 2. Buat Symbolic Link Storage

```bash
php artisan storage:link
```

Perintah ini diperlukan agar file foto profil dapat diakses melalui direktori publik.

### 3. Build Frontend

```bash
npm run build
```

### 4. Jalankan Laravel Development Server

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Struktur Database

Berikut tabel utama yang digunakan dalam aplikasi:

| Tabel | Keterangan |
|---|---|
| users | Data pengguna dan akun |
| categories | Data kategori barang |
| items | Data inventaris barang |
| loans | Data transaksi peminjaman |
| loan_details | Detail barang dalam peminjaman |
| returns | Data transaksi pengembalian |
| return_details | Detail barang yang dikembalikan |
| item_movements | Riwayat pergerakan stok |
| activity_logs | Riwayat aktivitas aplikasi |

Selain tabel utama, Laravel juga menggunakan tabel pendukung seperti `cache` dan `jobs`.

## Seeder

Seeder utama berada pada:

```text
database/seeders/DatabaseSeeder.php
```

Seeder yang dijalankan:

- UserSeeder
- CategorySeeder
- ItemSeeder
- LoanSeeder
- ReturnSeeder
- ItemMovementSeeder
- ActivityLogSeeder

Untuk menjalankan seluruh seeder:

```bash
php artisan db:seed
```

Untuk menjalankan migration sekaligus seeder:

```bash
php artisan migrate --seed
```

## Hak Akses Pengguna

Aplikasi memiliki dua jenis role:

### Admin
- Mengelola pengguna.
- Mengelola kategori dan barang.
- Mengelola stok inventaris.
- Memproses pengajuan peminjaman.
- Mencatat penyerahan dan pengembalian barang.
- Melihat riwayat pergerakan stok.
- Melihat log aktivitas.

### User
- Melihat informasi barang.
- Mengajukan peminjaman barang.
- Melihat riwayat peminjaman.
- Melihat detail transaksi peminjaman.
- Mengelola profil pribadi.

---

**Sistem Informasi Inventaris Sekolah**

Dikembangkan menggunakan Laravel 11.
