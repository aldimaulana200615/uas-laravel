<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PerpusKuSystemTest extends TestCase
{
    use RefreshDatabase;

    private function seedMasterData(): array
    {
        $kategori = Kategori::create(['nama_kategori' => 'Teknologi']);
        $penerbit = Penerbit::create(['nama_penerbit' => 'Informatika', 'alamat' => 'Bandung']);

        $admin = User::create([
            'name' => 'Admin PerpusKu',
            'email' => 'admin@perpusku.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $userAnggota = User::create([
            'name' => 'Anggota Satu',
            'email' => 'anggota@perpusku.test',
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);

        $anggota = Anggota::create([
            'user_id' => $userAnggota->id,
            'nim_atau_nik' => '251011700930',
            'no_hp' => '081234567890',
            'alamat' => 'Tangerang Selatan',
            'status_aktif' => true,
        ]);

        $buku = Buku::create([
            'kode_buku' => 'BK-001',
            'judul' => 'Pemrograman Laravel 11',
            'penulis' => 'Aldi Maulana',
            'kategori_id' => $kategori->id,
            'penerbit_id' => $penerbit->id,
            'tahun_terbit' => 2026,
            'stok' => 5,
        ]);

        return compact('kategori', 'penerbit', 'admin', 'userAnggota', 'anggota', 'buku');
    }

    /** Test 1: Login berhasil & redirect sesuai role */
    public function test_admin_can_login_and_redirect_to_dashboard(): void
    {
        $this->seedMasterData();

        $response = $this->post('/login', [
            'email' => 'admin@perpusku.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/admin/dashboard');
    }

    /** Test 2: Otorisasi Role (Anggota ditolak akses halaman Admin -> 403) */
    public function test_anggota_cannot_access_admin_buku_page(): void
    {
        $data = $this->seedMasterData();

        $response = $this->actingAs($data['userAnggota'])
            ->get('/admin/buku');

        $response->assertStatus(403);
    }

    /** Test 3: CRUD Tambah Buku oleh Admin */
    public function test_admin_can_create_buku(): void
    {
        $data = $this->seedMasterData();

        $response = $this->actingAs($data['admin'])
            ->post('/admin/buku', [
                'kode_buku' => 'BK-002',
                'judul' => 'Basis Data Modern',
                'penulis' => 'Budi Santoso',
                'kategori_id' => $data['kategori']->id,
                'penerbit_id' => $data['penerbit']->id,
                'tahun_terbit' => 2025,
                'stok' => 4,
            ]);

        $response->assertRedirect(route('admin.buku.index'));
        $this->assertDatabaseHas('buku', ['kode_buku' => 'BK-002']);
    }

    /** Test 4: Endpoint RESTful API Publik (Daftar Buku) */
    public function test_api_can_get_buku_list(): void
    {
        $this->seedMasterData();

        $response = $this->getJson('/api/v1/buku');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'meta',
            ]);
    }

    /** Test 5: Endpoint RESTful API Terproteksi (Login Sanctum + Tambah Buku) */
    public function test_api_authenticated_admin_can_create_buku(): void
    {
        $data = $this->seedMasterData();

        $login = $this->postJson('/api/v1/login', [
            'email' => 'admin@perpusku.test',
            'password' => 'password',
        ]);

        $login->assertStatus(200)->assertJson(['success' => true]);
        $token = $login->json('data.token');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/buku', [
                'kode_buku' => 'BK-API-99',
                'judul' => 'API Testing Laravel',
                'penulis' => 'Aldi Maulana',
                'kategori_id' => $data['kategori']->id,
                'penerbit_id' => $data['penerbit']->id,
                'tahun_terbit' => 2026,
                'stok' => 7,
            ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);
        $this->assertDatabaseHas('buku', ['kode_buku' => 'BK-API-99']);
    }

    /** Test 6: Aturan Bisnis Peminjaman via API (Stok berkurang otomatis) */
    public function test_api_peminjaman_decrements_buku_stock(): void
    {
        $data = $this->seedMasterData();
        $token = $data['userAnggota']->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/peminjaman', [
                'buku_id' => $data['buku']->id,
            ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('buku', [
            'id' => $data['buku']->id,
            'stok' => 4,
        ]);
    }
}