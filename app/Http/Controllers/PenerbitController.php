<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbit = Penerbit::withCount('buku')->orderBy('nama_penerbit')->paginate(10);
        return view('admin.penerbit.index', compact('penerbit'));
    }

    public function create()
    {
        return view('admin.penerbit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:150', 'unique:penerbit,nama_penerbit'],
            'kota' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:25'],
        ]);

        Penerbit::create($validated);

        return redirect()->route('admin.penerbit.index')
            ->with('success', 'Penerbit berhasil ditambahkan.');
    }

    public function edit(Penerbit $penerbit)
    {
        return view('admin.penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, Penerbit $penerbit)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:150', 'unique:penerbit,nama_penerbit,' . $penerbit->id],
            'kota' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:25'],
        ]);

        $penerbit->update($validated);

        return redirect()->route('admin.penerbit.index')
            ->with('success', 'Penerbit berhasil diperbarui.');
    }

    public function destroy(Penerbit $penerbit)
    {
        if ($penerbit->buku()->exists()) {
            return back()->with('error', 'Penerbit tidak dapat dihapus karena masih terhubung dengan data buku.');
        }

        $penerbit->delete();

        return redirect()->route('admin.penerbit.index')
            ->with('success', 'Penerbit berhasil dihapus.');
    }
}