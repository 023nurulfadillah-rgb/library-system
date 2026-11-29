# Library System

## Description
Sistem Informasi Perpustakaan Sederhana berbasis Laravel untuk mengelola pengguna, kategori, buku, anggota, serta transaksi peminjaman dan pengembalian.

## Features
- Authentication: login, logout, dan protected page
- User Management (khusus admin)
- Category Management (tambah, edit, hapus khusus admin)
- Book Management
- Member Management
- Borrowing Management: peminjaman, pengembalian, dan pembaruan stok otomatis
- Dashboard statistik

## Requirements
- PHP 8.3 atau lebih baru
- Composer
- MySQL (XAMPP)

## Installation
1. Clone repository: `git clone https://github.com/023nurulfadillah-rgb/library-system.git`
2. Masuk ke folder: `cd library-system`
3. Install dependency: `composer install`
4. Salin file environment: `copy .env.example .env`
5. Generate application key: `php artisan key:generate`
6. Buat database `library_system` di MySQL (lewat phpMyAdmin)
7. Sesuaikan file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
8. Jalankan migration dan seeder: `php artisan migrate --seed`
9. Jalankan server: `php artisan serve`
10. Buka `http://127.0.0.1:8000/login`

## Akun Demo
| Role    | Email               | Password    |
|---------|---------------------|-------------|
| Admin   | admin@example.com   | password123 |
| Petugas | petugas@example.com | password123 |

## Authors
- Nurul Fadillah
- Dahlia Ronauli