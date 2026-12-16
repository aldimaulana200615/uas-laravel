<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Penerbit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpusKuSystemTest extends TestCase
{
    use RefreshDatabase;

    private function buatDataMaster(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $userAnggota = User::factory()->create(['role' => 'anggota']);
        $anggota = Anggota::create([
            'user_id' => $userAnggota->id,
            'nim_atau_nik' => '251011700999',
            'alamat' => 'Pamulang, Tangerang Selatan',
            'no_hp' => '081234567890',
            'status_aktif' => true,
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => 'Pemrograman',
            'deskripsi' => 'Buku teknologi dan pemrograman',
        ]);

        $penerbit = Penerbit::create([
            'nama_penerbit' => 'Informatika',
            'kota' => 'Bandung',
        ]);

        $buku = Buku::create([
            'kode_buku' => 'BK-TEST-01',
            'judul' => 'Clean Code Laravel',
            'penulis' => 'Robert Martin',
            'kategori_id' => $kategori->id,
            'penerbit_id' => $penerbit->id,
            'tahun_terbit' => 2025,
            'stok' => 5,
            'deskripsi' => 'Panduan arsitektur bersih',
        ]);

        return compact('admin', 'userAnggota', 'anggota', 'kategori', 'penerbit', 'buku');
    }

    public function test_anggota_diblokir_saat_mengakses_halaman_admin(): void
    {
        $data = $this->buatDataMaster();

        $response = $this->actingAs($data['userAnggota'])->get('/admin/buku');

        $response->assertStatus(403);
    }

    public function test_admin_dapat_menambah_buku_dan_input_xss_disanitasi(): void
    {
        $data = $this->buatDataMaster();

        $response = $this->actingAs($data['admin'])->post('/admin/buku', [
            'kode_buku' => 'BK-TEST-02',
            'judul' => '<script>alert("xss")</script>Keamanan Web',
            'penulis' => '<b>Penulis Aman</b>',
            'kategori_id' => $data['kategori']->id,
            'penerbit_id' => $data['penerbit']->id,
            'tahun_terbit' => 2026,
            'stok' => 3,
            'deskripsi' => '<script>hack()</script>Deskripsi aman',
        ]);

        $response->assertRedirect('/admin/buku');
        $this->assertDatabaseHas('buku', [
            'kode_buku' => 'BK-TEST-02',
            'judul' => 'alert("xss")Keamanan Web',
            'penulis' => 'Penulis Aman',
        ]);
    }

    public function test_anggota_pinjam_buku_stok_berkurang_dan_maksimal_3_buku(): void
    {
        $data = $this->buatDataMaster();

        for ($i = 1; $i <= 3; $i++) {
            $res = $this->actingAs($data['userAnggota'])->post('/anggota/peminjaman', [
                'buku_id' => $data['buku']->id,
            ]);
            $res->assertRedirect('/anggota/peminjaman');
        }

        $this->assertDatabaseHas('buku', [
            'id' => $data['buku']->id,
            'stok' => 2,
        ]);

        $resKeempat = $this->actingAs($data['userAnggota'])->post('/anggota/peminjaman', [
            'buku_id' => $data['buku']->id,
        ]);
        $resKeempat->assertSessionHas('error');
    }

    public function test_admin_proses_pengembalian_memulihkan_stok_dan_menghitung_denda(): void
    {
        $data = $this->buatDataMaster();

        $peminjaman = Peminjaman::create([
            'kode_peminjaman' => 'TRX-TEST-LATE',
            'anggota_id' => $data['anggota']->id,
            'tanggal_pinjam' => Carbon::today()->subDays(10)->toDateString(),
            'tanggal_jatuh_tempo' => Carbon::today()->subDays(3)->toDateString(),
            'status' => 'dipinjam',
            'total_denda' => 0,
        ]);
        $peminjaman->buku()->attach($data['buku']->id, ['jumlah' => 1]);
        $data['buku']->decrement('stok', 1);

        $response = $this->actingAs($data['admin'])
            ->patch("/admin/peminjaman/{$peminjaman->id}/kembalikan");

        $response->assertRedirect('/admin/peminjaman');

        $this->assertDatabaseHas('buku', ['id' => $data['buku']->id, 'stok' => 5]);
        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'dikembalikan',
            'total_denda' => 3000,
        ]);
    }
}