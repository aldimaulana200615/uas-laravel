<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function katalogAnggota(Request $request)
    {
        $query = Buku::with(['kategori', 'penerbit']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('kode_buku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $buku = $query->latest()->paginate(9)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('anggota.katalog', compact('buku', 'kategori'));
    }

    public function index(Request $request)
    {
        $query = Buku::with(['kategori', 'penerbit']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('kode_buku', 'like', "%{$search}%");
            });
        }

        $buku = $query->latest()->paginate(10)->withQueryString();
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $penerbit = Penerbit::orderBy('nama_penerbit')->get();
        return view('admin.buku.create', compact('kategori', 'penerbit'));
    }

    public function store(StoreBukuRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('sampul-buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $penerbit = Penerbit::orderBy('nama_penerbit')->get();
        return view('admin.buku.edit', compact('buku', 'kategori', 'penerbit'));
    }

    public function update(UpdateBukuRequest $request, Buku $buku)
    {
        $data = $request->validated();

        if ($request->hasFile('sampul')) {
            if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
                Storage::disk('public')->delete($buku->sampul);
            }
            $data['sampul'] = $request->file('sampul')->store('sampul-buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam anggota.');
        }

        if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
            Storage::disk('public')->delete($buku->sampul);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}