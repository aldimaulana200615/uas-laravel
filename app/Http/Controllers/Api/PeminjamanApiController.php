<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PeminjamanApiController extends Controller
{
    private const MAKSIMAL_BUKU_AKTIF = 3;

    public function pinjam(Request $request)
    {
        $anggota = $request->user()->anggota;

        if (! $anggota || ! $anggota->status_aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Akun anggota tidak aktif atau tidak ditemukan.',
                'data' => null,
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'buku_id' => ['required', 'exists:buku,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'data' => $validator->errors(),
            ], 422);
        }

        $sedangDipinjam = DB::table('detail_peminjaman')
            ->join('peminjaman', 'detail_peminjaman.peminjaman_id', '=', 'peminjaman.id')
            ->where('peminjaman.anggota_id', $anggota->id)
            ->where('peminjaman.status', 'dipinjam')
            ->sum('detail_peminjaman.jumlah');

        if ($sedangDipinjam >= self::MAKSIMAL_BUKU_AKTIF) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota peminjaman penuh! Maksimal 3 buku aktif.',
                'data' => null,
            ], 422);
        }

        try {
            $peminjaman = DB::transaction(function () use ($request, $anggota) {
                $buku = Buku::lockForUpdate()->findOrFail($request->buku_id);

                if ($buku->stok < 1) {
                    throw new \Exception('Stok buku sedang habis.');
                }

                $trx = Peminjaman::create([
                    'kode_peminjaman' => 'TRX-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                    'anggota_id' => $anggota->id,
                    'tanggal_pinjam' => now()->toDateString(),
                    'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                    'status' => 'dipinjam',
                    'total_denda' => 0,
                    'catatan' => 'Peminjaman via REST API',
                ]);

                $trx->buku()->attach($buku->id, ['jumlah' => 1]);
                $buku->decrement('stok', 1);

                return $trx->load('buku');
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman buku berhasil dicatat.',
            'data' => $peminjaman,
        ], 201);
    }
}