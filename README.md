# Coffee Shop Transaction Management System

Aplikasi web manajemen transaksi coffee shop berbasis Laravel 12 dengan fitur:

- Authentication Laravel Breeze
- Role admin dan kasir
- CRUD master kasir, member, menu, dan user
- POS transaksi baru
- Riwayat transaksi, detail transaksi, dan cetak struk
- Dashboard analytics dengan Chart.js
- Laporan harian, bulanan, tahunan
- Export PDF dan Excel

## Stack

- Laravel 12
- PHP 8.2+
- Eloquent ORM
- Blade Template Engine
- Bootstrap 5
- SQLite default untuk quick start lokal
- Kompatibel dengan MySQL melalui konfigurasi `.env`

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Default Login

- Admin
  - Email: `admin@coffee.com`
  - Password: `admin123`
- Kasir
  - Email: `kasir@coffee.com`
  - Password: `kasir123`

## Catatan Database

Secara default `.env.example` sudah disiapkan untuk SQLite agar project bisa langsung dijalankan tanpa setup database server tambahan.

Jika ingin memakai MySQL, ubah bagian berikut di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffee_shop
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan kembali:

```bash
php artisan migrate:fresh --seed
```
