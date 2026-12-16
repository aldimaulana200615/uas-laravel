<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalBuku = Buku::sum('stok');
        $judulBuku = Buku::count();
        $totalKategori = Kategori::count();
        $totalAnggota = Anggota::where('status_aktif', true)->count();
        $pinjamAktif = Peminjaman::where('status', 'dipinjam')->count();
        $totalDenda = Peminjaman::sum('total_denda');

        $transaksiTerbaru = Peminjaman::with(['anggota.user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'judulBuku',
            'totalKategori',
            'totalAnggota',
            'pinjamAktif',
            'totalDenda',
            'transaksiTerbaru'
        ));
    }

    public function anggota()
    {
        $user = Auth::user();
        $anggota = $user->anggota;

        $pinjamanAktif = Peminjaman::with('buku')
            ->where('anggota_id', $anggota->id)
            ->where('status', 'dipinjam')
            ->get();

        $jumlahBukuDipinjam = $pinjamanAktif->sum(fn ($p) => $p->buku->sum('pivot.jumlah'));
        $sisaKuota = max(0, 3 - $jumlahBukuDipinjam);

        $riwayatPinjam = Peminjaman::with('buku')
            ->where('anggota_id', $anggota->id)
            ->latest()
            ->take(5)
            ->get();

        $katalogTerbaru = Buku::with(['kategori', 'penerbit'])
            ->latest()
            ->take(6)
            ->get();

        return view('anggota.dashboard', compact(
            'anggota',
            'pinjamanAktif',
            'jumlahBukuDipinjam',
            'sisaKuota',
            'riwayatPinjam',
            'katalogTerbaru'
        ));
    }
}