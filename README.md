# Perpustakaan Digital

Aplikasi web sistem peminjaman perpustakaan berbasis **Laravel 13**. Terdapat dua peran: **admin** yang mengelola buku dan peminjaman, dan **peminjam** yang mencari serta meminjam buku.

## Deskripsi
Aplikasi ini menggantikan pencatatan peminjaman manual. Peminjam dapat melihat katalog, meminjam buku secara mandiri, dan memantau jatuh tempo. Admin mengelola data buku dan menandai buku yang dikembalikan, dengan stok yang diperbarui otomatis.

## Fitur Utama

**Umum**
- Registrasi, login, dan logout
- Pengalihan halaman otomatis sesuai peran

**Admin**
- CRUD data buku (judul, penulis, kategori, tahun, stok, deskripsi)
- Pencarian buku dan pagination
- Daftar seluruh peminjaman, termasuk penanda "Terlambat"
- Menandai buku dikembalikan (stok bertambah otomatis)
- Buku yang sedang dipinjam tidak dapat dihapus

**Peminjam**
- Katalog buku dengan pencarian dan filter kategori
- Pinjam buku satu klik (masa pinjam 7 hari, maksimal 3 pinjaman aktif)
- Halaman "Pinjaman Saya" berisi riwayat dan status

## Teknologi
Laravel 13, PHP 8.3+, SQLite, Blade, Bootstrap 5, Eloquent ORM

## Konsep Laravel yang Diterapkan
- Routing (grup, prefix, named route, route resource)
- Controller (resource controller dan controller biasa)
- Model, relasi Eloquent (`hasMany`, `belongsTo`), dan casts
- Migration, Factory, dan Seeder
- Blade (layout, `@extends`, `@yield`, `@forelse`, `@error`)
- Validasi form
- Autentikasi (session) dengan middleware `auth` dan `guest`
- Middleware kustom `EnsureUserIsAdmin` (otorisasi berbasis peran)
- Mass assignment protection (`#[Fillable]`)

## Teknologi / Konsep Tambahan
- Role admin dan peminjam
- `DB::transaction` dan `lockForUpdate` untuk menjaga konsistensi stok
- Eager loading (`with`) untuk menghindari N+1 query
- Pencarian, filter, dan pagination
- Aturan bisnis di sisi server (batas pinjaman, tidak boleh pinjam ganda)

## Instalasi
1. `git clone https://github.com/Alexandronainggolan/perpusku.git`
2. `cd perpusku`
3. `composer install`
4. `cp .env.example .env` (Windows PowerShell: `copy .env.example .env`)
5. `php artisan key:generate`
6. Pastikan ekstensi PHP `pdo_sqlite` dan `sqlite3` aktif
7. `php artisan migrate --seed`
8. `php artisan serve`
9. Buka `http://127.0.0.1:8000`

## Akun Demo
Password semua akun: `password`

| Peran | Email |
|---|---|
| Admin | admin@perpus.test |
| Peminjam | budi@perpus.test |
| Peminjam | siti@perpus.test |

## Struktur Database
- `users`: data pengguna, kolom `role` (`admin` atau `member`)
- `books`: data buku dan stok
- `loans`: transaksi peminjaman (`user_id`, `book_id`, `borrowed_at`, `due_at`, `returned_at`)

## Referensi
Dokumentasi resmi Laravel (laravel.com/docs) dan Bootstrap 5.

