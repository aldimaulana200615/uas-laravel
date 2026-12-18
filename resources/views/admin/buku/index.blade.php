<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Manajemen Koleksi Buku</h1>
                    <p class="text-sm text-slate-500">Kelola master data buku, stok eksemplar, kategori, dan penerbit.</p>
                </div>
                <a href="{{ route('admin.buku.create') }}" class="px-4 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow transition">
                    + Tambah Buku Baru
                </a>
            </div>

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm font-medium">{{ session('error') }}</div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100">
                    <form method="GET" action="{{ route('admin.buku.index') }}" class="flex gap-2 max-w-md">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, judul, atau penulis..."
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-900">Cari</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3">Sampul</th>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Judul & Penulis</th>
                                <th class="px-5 py-3">Kategori</th>
                                <th class="px-5 py-3">Penerbit</th>
                                <th class="px-5 py-3">Tahun</th>
                                <th class="px-5 py-3">Stok</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($buku as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3.5">
                                        @if($item->sampul)
                                            <img src="{{ asset('storage/' . $item->sampul) }}" alt="Sampul {{ $item->judul }}"
                                                 class="h-14 w-10 object-cover rounded-lg border border-slate-200 shadow-sm">
                                        @else
                                            <div class="h-14 w-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 font-medium text-center leading-tight">
                                                No Cover
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 font-mono font-semibold text-indigo-700">{{ $item->kode_buku }}</td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-bold text-slate-900">{{ $item->judul }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->penulis }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="px-5 py-3.5">{{ $item->penerbit->nama_penerbit ?? '-' }}</td>
                                    <td class="px-5 py-3.5">{{ $item->tahun_terbit }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right space-x-2">
                                        <a href="{{ route('admin.buku.edit', $item) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                        <form action="{{ route('admin.buku.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-8 text-center text-slate-400">Belum ada data buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">
                    {{ $buku->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>