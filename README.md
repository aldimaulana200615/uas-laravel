# PerpusKu — Sistem Informasi Manajemen Perpustakaan

Aplikasi manajemen perpustakaan berbasis web yang dibangun menggunakan **Laravel 11**, **MySQL**, dan **Laravel Sanctum** untuk autentikasi REST API. Project ini dibuat sebagai tugas akhir / UAS mata kuliah Sistem Informasi.

## Fitur Utama
- **Autentikasi & Role-Based Access Control (RBAC):** Pemisahan hak akses antara **Admin (Pustakawan)** dan **Anggota**.
- **Manajemen Buku (CRUD):** Kelola data buku lengkap dengan kategori, penerbit, stok, dan unggah sampul buku.
- **Peminjaman & Pengembalian:** Pencatatan transaksi peminjaman dengan pengurangan stok buku otomatis.
- **RESTful API (Laravel Sanctum):** Endpoint terproteksi *Bearer Token* untuk integrasi dan pengujian via Postman.

## Teknologi yang Digunakan
- **Framework:** Laravel 11 (PHP 8.3)
- **Database:** MySQL (via Laragon & SQLyog)
- **API Auth:** Laravel Sanctum
- **Testing:** Postman & PHPUnit

## Akun Pengujian (Default)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@perpusku.test` | `password` |
| **Anggota** | `anggota@perpusku.test` | `password` |

## Cara Menjalankan di Lokal
1. Clone atau buka folder project di terminal.
2. Jalankan instalasi dependency:
   ```bash
   composer install