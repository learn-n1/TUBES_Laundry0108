# 🧺 Laundry Management System

Sistem Informasi Manajemen Laundry modern berbasis web yang dibangun menggunakan **Laravel** dan **Tailwind CSS**. Aplikasi ini dirancang untuk mengelola operasional bisnis laundry secara terintegrasi, mulai dari pencatatan pesanan, pengelolaan stok bahan baku, simulasi pembayaran digital, hingga pencetakan struk nota transaksi.

---

## 🚀 Fitur Utama

- **🔐 Multi-Role Access Control (RBAC):**
  - **Owner (Manager):** Akses penuh ke seluruh sistem, statistik transaksi, laporan keuangan, serta pengelolaan stok bahan (*supplies*).
  - **Karyawan (Kasir/Staf):** Mengelola transaksi harian, memperbarui status cucian & pembayaran, serta melihat daftar stok (*read-only*).
  - **Pelanggan (Customer):** Melihat riwayat transaksi pribadi dan melakukan simulasi pembayaran.
- **🧾 Cetak Struk Nota Thermal:** Layout cetak nota otomatis yang disesuaikan untuk printer struk thermal ukuran **80mm** (`cetak.blade.php`).
- **📱 Simulasi Pembayaran QRIS:** Fitur preview barcode QRIS dinamis untuk mempermudah proses transaksi pembayaran pelanggan.
- **📦 Manajemen Supplies & Stok:** Pelakakan sisa stok bahan laundry (deterjen, pelembut, dll.) dengan proteksi hak akses ketat di tingkat controller/middleware.
- **👤 Otomatisasi Registrasi Pelanggan:** Pendaftaran akun baru via `/register` yang otomatis terhubung dengan master data pelanggan (*customer profile*).

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.x, [Laravel Framework](https://laravel.com)
- **Frontend:** [Tailwind CSS](https://tailwindcss.com), Blade Templating Engine
- **Database:** MySQL / MariaDB
- **Tools Tambahan:** Laravel Pint (Code Formatter)

---

## 📋 Prasyarat Sistem

Sebelum menjalankan proyek ini, pastikan sistem kamu telah terinstal:

- **PHP** `>= 8.1`
- **Composer** `>= 2.0`
- **Node.js** `>= 18.x` & **NPM**
- **MySQL / MariaDB** (via Laragon, XAMPP, atau MySQL Server)

---

## ⚡ Panduan Instalasi & Penggunaan

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal:

Clone Repositori
```bash
git clone [https://github.com/USERNAME_GITHUB_KAMU/NAMA_REPO_KAMU.git](https://github.com/USERNAME_GITHUB_KAMU/NAMA_REPO_KAMU.git)
cd NAMA_REPO_KAMU

composer install
npm install

cp .env.example .env

php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_laundry
DB_USERNAME=root
DB_PASSWORD=

php artisan migrate --seed

php artisan storage:link

php artisan serve

npm run dev

Buka browser dan akses aplikasi melalui alamat: http://127.0.0.1:8000
