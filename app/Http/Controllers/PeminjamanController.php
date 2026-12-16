<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    private const TARIF_DENDA_PER_HARI = 1000;
    private const MAKSIMAL_BUKU_AKTIF = 3;

    // ==================== ROLE ADMIN ====================

    public function indexAdmin(Request $request)
    {
        $query = Peminjaman::with(['anggota.user', 'buku']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->latest()->paginate(10)->withQueryString();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function createAdmin()
    {
        $anggota = Anggota::with('user')->where('status_aktif', true)->get();
        $buku = Buku::with('kategori')->where('stok', '>', 0)->orderBy('judul')->get();

        return view('admin.peminjaman.create', compact('anggota', 'buku'));
    }

    public function storeAdmin(StorePeminjamanRequest $request)
    {
        $anggota = Anggota::findOrFail($request->anggota_id);

        if (! $anggota->status_aktif) {
            return back()->with('error', 'Anggota berstatus nonaktif dan tidak dapat meminjam buku.');
        }

        // Hitung jumlah buku yang masih aktif dipinjam anggota tersebut
        $sedangDipinjam = DB::table('detail_peminjaman')
            ->join('peminjaman', 'detail_peminjaman.peminjaman_id', '=', 'peminjaman.id')
            ->where('peminjaman.anggota_id', $anggota->id)
            ->where('peminjaman.status', 'dipinjam')
            ->sum('detail_peminjaman.jumlah');

        $jumlahBaru = count($request->buku_ids);

        if (($sedangDipinjam + $jumlahBaru) > self::MAKSIMAL_BUKU_AKTIF) {
            $sisa = max(0, self::MAKSIMAL_BUKU_AKTIF - $sedangDipinjam);
            return back()->withInput()->with('error', "Batas maksimal pinjam adalah 3 buku aktif. Anggota ini sedang meminjam {$sedangDipinjam} buku (sisa kuota: {$sisa} buku).");
        }

        try {
            DB::transaction(function () use ($request, $anggota) {
                $tglPinjam = Carbon::parse($request->tanggal_pinjam);
                $tglJatuhTempo = $tglPinjam->copy()->addDays((int) $request->lama_pinjam);

                $peminjaman = Peminjaman::create([
                    'kode_peminjaman' => 'TRX-' . now()->format('YmdHis'),
                    'anggota_id' => $anggota->id,
                    'tanggal_pinjam' => $tglPinjam->toDateString(),
                    'tanggal_jatuh_tempo' => $tglJatuhTempo->toDateString(),
                    'status' => 'dipinjam',
                    'total_denda' => 0,
                    'catatan' => $request->catatan,
                ]);

                foreach ($request->buku_ids as $bukuId) {
                    $buku = Buku::lockForUpdate()->findOrFail($bukuId);

                    if ($buku->stok < 1) {
                        throw new \Exception("Stok buku '{$buku->judul}' baru saja habis.");
                    }

                    $peminjaman->buku()->attach($buku->id, [
                        'jumlah' => 1,
                        'status' => 'dipinjam',
                        'denda' => 0,
                    ]);

                    $buku->decrement('stok', 1);
                }
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dicatat dan stok buku otomatis berkurang.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Transaksi ini sudah berstatus dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $hariIni = Carbon::today();
            $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo);

            $hariTerlambat = $hariIni->gt($jatuhTempo) ? $jatuhTempo->diffInDays($hariIni) : 0;
            $totalDenda = $hariTerlambat * self::TARIF_DENDA_PER_HARI;

            foreach ($peminjaman->buku as $buku) {
                $qty = $buku->pivot->jumlah;
                $buku->increment('stok', $qty);

                $peminjaman->buku()->updateExistingPivot($buku->id, [
                    'status' => 'dikembalikan',
                    'tanggal_kembali' => $hariIni->toDateString(),
                    'denda' => 0,
                ]);
            }

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => $hariIni->toDateString(),
                'total_denda' => $totalDenda,
            ]);
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Buku berhasil dikembalikan, stok telah dipulihkan, dan denda dihitung otomatis.');
    }

    // ==================== ROLE ANGGOTA ====================

    public function indexAnggota()
    {
        $anggota = Auth::user()->anggota;
        $peminjaman = Peminjaman::with('buku')
            ->where('anggota_id', $anggota->id)
            ->latest()
            ->paginate(10);

        return view('anggota.peminjaman.index', compact('peminjaman'));
    }

    public function storeAnggota(Request $request)
    {
        $request->validate([
            'buku_id' => ['required', 'exists:buku,id'],
        ]);

        $anggota = Auth::user()->anggota;

        if (! $anggota || ! $anggota->status_aktif) {
            return back()->with('error', 'Status keanggotaan Anda tidak aktif.');
        }

        $sedangDipinjam = DB::table('detail_peminjaman')
            ->join('peminjaman', 'detail_peminjaman.peminjaman_id', '=', 'peminjaman.id')
            ->where('peminjaman.anggota_id', $anggota->id)
            ->where('peminjaman.status', 'dipinjam')
            ->sum('detail_peminjaman.jumlah');

        if ($sedangDipinjam >= self::MAKSIMAL_BUKU_AKTIF) {
            return back()->with('error', 'Kuota peminjaman penuh! Anda sudah meminjam 3 buku aktif. Kembalikan buku terlebih dahulu.');
        }

        try {
            DB::transaction(function () use ($request, $anggota) {
                $buku = Buku::lockForUpdate()->findOrFail($request->buku_id);

                if ($buku->stok < 1) {
                    throw new \Exception('Maaf, stok buku ini sedang habis.');
                }

                $peminjaman = Peminjaman::create([
                    'kode_peminjaman' => 'TRX-' . now()->format('YmdHis'),
                    'anggota_id' => $anggota->id,
                    'tanggal_pinjam' => now()->toDateString(),
                    'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                    'status' => 'dipinjam',
                    'total_denda' => 0,
                    'catatan' => 'Peminjaman mandiri via portal anggota',
                ]);

                $peminjaman->buku()->attach($buku->id, [
                    'jumlah' => 1,
                    'status' => 'dipinjam',
                    'denda' => 0,
                ]);

                $buku->decrement('stok', 1);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('anggota.peminjaman.index')
            ->with('success', 'Peminjaman buku berhasil! Batas pengembalian 7 hari dari hari ini.');
    }
}