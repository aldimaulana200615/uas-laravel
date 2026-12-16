<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Data Anggota Perpustakaan</h1>
                    <p class="text-sm text-slate-500">Kelola profil dan status keanggotaan aktif peminjam.</p>
                </div>
                <a href="{{ route('admin.anggota.create') }}" class="px-4 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow">+ Tambah Anggota</a>
            </div>

            @if(session('success')) <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm">{{ session('error') }}</div> @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100">
                    <form method="GET" action="{{ route('admin.anggota.index') }}" class="flex gap-2 max-w-md">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau NIM/NIK..." class="w-full rounded-xl border-slate-300 text-sm">
                        <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl">Cari</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">NIM / NIK</th>
                                <th class="px-6 py-3">Nama & Email</th>
                                <th class="px-6 py-3">No. HP</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($anggota as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3.5 font-mono font-semibold text-indigo-700">{{ $item->nim_atau_nik }}</td>
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-slate-900">{{ $item->user->name ?? '-' }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->user->email ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">{{ $item->no_hp }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right space-x-2">
                                        <a href="{{ route('admin.anggota.edit', $item) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                        <form action="{{ route('admin.anggota.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus anggota beserta akun login-nya?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada data anggota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">{{ $anggota->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>