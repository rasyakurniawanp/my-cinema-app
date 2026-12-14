# My Cinema App (Sistem Manajemen Bioskop)

Aplikasi manajemen bioskop berbasis **Laravel 12** dan **MySQL** yang telah diperbaiki dan dikonfigurasi agar siap di-deploy pada infrastruktur **Microsoft Azure** (Multi Web Server VM + Azure Database for MySQL Flexible Server + Azure Load Balancer).

## Fitur Utama
- Autentikasi pengguna (`Login`, `Register`, `Logout`) dengan session tersimpan di database (`SESSION_DRIVER=database`).
- Dashboard ringkasan data real-time + indikator hostname server.
- CRUD lengkap untuk 7 modul: **Film**, **Studio**, **Jadwal**, **Pelanggan**, **Pemesanan**, **Pembayaran**, dan **Detail Tiket**.
- Endpoint kesehatan `/up` (untuk Azure Load Balancer Health Probe) dan `/api/health` (JSON status koneksi database + hostname server).

## Akun Demo (Hasil Seeder)
- **Email:** `admin@example.com`
- **Password:** `password`

## Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
# Buat database MySQL 'tubes_paw' lalu sesuaikan DB_USERNAME & DB_PASSWORD di .env
php artisan migrate --seed
php artisan serve
```
Buka `http://127.0.0.1:8000`.
