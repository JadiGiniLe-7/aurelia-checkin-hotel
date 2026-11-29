# Hotel Check-in Dashboard

Sistem manajemen hotel berbasis web menggunakan **Laravel 13** untuk mengelola tamu, kamar, pemesanan, dan pembayaran.

## Tech Stack

- **Backend**: Laravel 13, PHP 8.3+
- **Frontend**: Bootstrap 5, DataTables, SweetAlert2
- **Database**: MySQL 8
- **Auth & RBAC**: Laravel built-in Auth + Spatie Laravel Permission

## Roles

| Role        | Akses                                              |
|-------------|---------------------------------------------------|
| `admin`     | Full akses: manage users, rooms, all bookings     |
| `receptionist` | Manage bookings, check-in/out, payment entry  |

## Fitur

| Modul             | Halaman / Endpoint                          |
|-------------------|---------------------------------------------|
| Authentication    | Login, Logout                               |
| Dashboard         | Statistik ringkasan                         |
| Manajemen Kamar   | CRUD rooms & room types                     |
| Manajemen Tamu    | CRUD guests (data tamu)                     |
| Pemesanan         | CRUD bookings, check-in, check-out          |
| Pembayaran        | Tambah & verifikasi payment per booking     |
| Manajemen User    | CRUD users & assign role (admin only)       |

## Instalasi

```bash
git clone <repo-url>
cd hotel-checkin-dashboard
composer install
cp .env.example .env
php artisan key:generate
# Edit .env (DB credentials)
php artisan migrate --seed
php artisan serve
```

## Deploy ke Vercel

Aplikasi ini dapat dijalankan di Vercel menggunakan Container Runtime (Beta) dan `Dockerfile` di root proyek. Container memakai PHP 8.3 dan Apache dengan document root `public/`. Hubungkan database MySQL eksternal melalui environment variables Vercel. Filesystem container hanya sementara; gunakan layanan eksternal untuk file upload, session, dan cache yang harus bertahan antar-request.

**Default credentials** setelah seeder:
- Admin: `admin@hotel.com` / `password`
- Resepsionis: `resepsionis@hotel.com` / `password`

## Struktur Database

Lihat ERD di Notion Project Board.
