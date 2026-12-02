<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## RBAC Laboratorium

Empat role aplikasi:

- `analis_lab`: membuat transaksi, mengubah transaksi miliknya sendiri selama status `draft`.
- `asisten_lab` (Asisten QC / Quality Control): melihat dan mengoreksi semua transaksi, menyetujui draft, serta mengelola master laboratorium.
- `viewer`: hanya membaca dashboard/riwayat dan mengunduh laporan.
- `admin_it`: dapat membaca dashboard/riwayat laboratorium dan mengelola akun melalui menu Manajemen User; tidak dapat menginput, mengedit, menyetujui transaksi, atau mengelola master data.

Checkout ini memakai **Laravel 10.50.5** dengan PHP 8.1. Alias `role` karena itu terdaftar pada `app/Http/Kernel.php`. Pada Laravel 11/12, daftarkan alias di bagian `withMiddleware` pada `bootstrap/app.php`:

```php
<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->create();
```

Konfigurasi database MySQL lokal di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_lab_pks
DB_USERNAME=root
DB_PASSWORD=
```

MySQL tidak membuat database hanya dari konfigurasi Laravel. Buat `db_lab_pks` di Laragon/phpMyAdmin atau jalankan SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS db_lab_pks
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Alternatif SQLite: ekstensi `pdo_sqlite` dan `sqlite3` tersedia pada paket PHP Laragon yang digunakan, tetapi saat ini belum aktif. Buka `php.ini` yang ditunjukkan oleh `php --ini`, aktifkan kedua baris ekstensi tersebut, lalu mulai ulang terminal dan server PHP. Gunakan konfigurasi berikut dan buat file database kosong `database/database.sqlite`:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Setelah database siap, jalankan migrasi dan seeder pada environment `local` atau `testing`:

```bash
php artisan migrate --seed
```

Seeder membuat akun demo berikut dengan password `password`. Akun ini hanya dibuat pada environment `local` atau `testing`; ubah password sebelum membagikan lingkungan demo.

| Role | Email | Password |
|---|---|---|---|
| Analis Lab | `analis@pks.com` | `password` |
| Asisten QC (Quality Control) | `asisten@pks.com` | `password` |
| Viewer (Manajemen/Proses) | `manager@pks.com` | `password` |
| Admin IT | `admin@pks.com` | `password` |

Pendaftaran publik dinonaktifkan. Akun baru, perubahan role/status, dan reset password hanya dapat dilakukan melalui menu Admin IT. Transaksi tidak memiliki route hapus; persetujuan merekam `approved_by` dan mengubah status menjadi `approved`.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# Sistem-Informasi-Laboratorium-PKS
# Sistem-Lboratorium-PAR
