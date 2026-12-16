<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nim_atau_nik', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $anggota = $query->latest()->paginate(10)->withQueryString();
        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nim_atau_nik' => ['required', 'string', 'max:30', 'unique:anggota,nim_atau_nik'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'anggota',
            ]);

            Anggota::create([
                'user_id' => $user->id,
                'nim_atau_nik' => $validated['nim_atau_nik'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
                'status_aktif' => $validated['status_aktif'],
            ]);
        });

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota dan akun login berhasil dibuat.');
    }

    public function edit(Anggota $anggotum)
    {
        $anggota = $anggotum->load('user');
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($anggotum->user_id)],
            'nim_atau_nik' => ['required', 'string', 'max:30', Rule::unique('anggota', 'nim_atau_nik')->ignore($anggotum->id)],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $anggotum) {
            $anggotum->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $anggotum->update([
                'nim_atau_nik' => $validated['nim_atau_nik'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
                'status_aktif' => $validated['status_aktif'],
            ]);
        });

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        if ($anggotum->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif.');
        }

        $anggotum->user->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}