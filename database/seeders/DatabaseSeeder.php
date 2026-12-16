<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin (Pustakawan)
        User::create([
            'name' => 'Admin Pustakawan',
            'email' => 'admin@perpusku.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Buat Akun Anggota 1
        $userAnggota1 = User::create([
            'name' => 'Aldi Maulana',
            'email' => 'anggota1@perpusku.test',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
        ]);

        Anggota::create([
            'user_id' => $userAnggota1->id,
            'nim_atau_nik' => '251011700930',
            'no_hp' => '081234567890',
            'alamat' => 'Pamulang, Tangerang Selatan',
            'status_aktif' => true,
        ]);

        // 3. Buat Akun Anggota 2
        $userAnggota2 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'anggota2@perpusku.test',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
        ]);

        Anggota::create([
            'user_id' => $userAnggota2->id,
            'nim_atau_nik' => '251011700931',
            'no_hp' => '081298765432',
            'alamat' => 'Ciputat, Tangerang Selatan',
            'status_aktif' => true,
        ]);

        // 4. Data Master Kategori
        $katTeknologi = Kategori::create([
            'nama_kategori' => 'Teknologi & Pemrograman',
            'deskripsi' => 'Buku seputar rekayasa perangkat lunak, web, dan basis data.',
        ]);

        $katBisnis = Kategori::create([
            'nama_kategori' => 'Bisnis & Manajemen',
            'deskripsi' => 'Buku seputar manajemen proyek, ekonomi, dan kewirausahaan.',
        ]);

        $katSains = Kategori::create([
            'nama_kategori' => 'Sains & Matematika',
            'deskripsi' => 'Buku ilmu pengetahuan alam, logika, dan statistika.',
        ]);

        // 5. Data Master Penerbit
        $penInformatika = Penerbit::create([
            'nama_penerbit' => 'Penerbit Informatika',
            'alamat' => 'Bandung, Jawa Barat',
            'telepon' => '022-2501234',
        ]);

        $penGramedia = Penerbit::create([
            'nama_penerbit' => 'Elex Media Komputindo',
            'alamat' => 'Jakarta Pusat',
            'telepon' => '021-53650110',
        ]);

        // 6. Data Master Buku
        Buku::create([
            'kategori_id' => $katTeknologi->id,
            'penerbit_id' => $penInformatika->id,
            'kode_buku' => 'BK-001',
            'judul' => 'Pemrograman Web Modern dengan Laravel 11',
            'penulis' => 'Rinaldi Munir',
            'tahun_terbit' => 2025,
            'stok' => 5,
        ]);

        Buku::create([
            'kategori_id' => $katTeknologi->id,
            'penerbit_id' => $penGramedia->id,
            'kode_buku' => 'BK-002',
            'judul' => 'Arsitektur Basis Data & SQL Lanjut',
            'penulis' => 'Abdul Kadir',
            'tahun_terbit' => 2024,
            'stok' => 4,
        ]);

        Buku::create([
            'kategori_id' => $katBisnis->id,
            'penerbit_id' => $penGramedia->id,
            'kode_buku' => 'BK-003',
            'judul' => 'Analisa Proses Bisnis untuk Sistem Informasi',
            'penulis' => 'Jogiyanto HM',
            'tahun_terbit' => 2023,
            'stok' => 3,
        ]);

        Buku::create([
            'kategori_id' => $katTeknologi->id,
            'penerbit_id' => $penInformatika->id,
            'kode_buku' => 'BK-004',
            'judul' => 'Keamanan Aplikasi Web & Mitigasi OWASP',
            'penulis' => 'Onno W. Purbo',
            'tahun_terbit' => 2025,
            'stok' => 6,
        ]);

        Buku::create([
            'kategori_id' => $katSains->id,
            'penerbit_id' => $penInformatika->id,
            'kode_buku' => 'BK-005',
            'judul' => 'Algoritma dan Struktur Data Terapan',
            'penulis' => 'Rosa A.S',
            'tahun_terbit' => 2024,
            'stok' => 2,
        ]);
    }
}