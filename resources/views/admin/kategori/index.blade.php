<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Master Data Kategori</h1>
                    <p class="text-sm text-slate-500">Kelola kategori pengelompokan buku perpustakaan.</p>
                </div>
                <a href="{{ route('admin.kategori.create') }}" class="px-4 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow">+ Tambah Kategori</a>
            </div>

            @if(session('success')) <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm">{{ session('error') }}</div> @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Nama Kategori</th>
                            <th class="px-6 py-3">Deskripsi</th>
                            <th class="px-6 py-3">Jumlah Judul</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kategori as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3.5 font-bold text-slate-900">{{ $item->nama_kategori }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="px-6 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $item->buku_count }} Buku</span></td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-slate-100">{{ $kategori->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>