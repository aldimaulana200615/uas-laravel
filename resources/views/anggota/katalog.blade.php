<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Katalog Koleksi Buku</h1>
                    <p class="text-sm text-slate-500">Cari buku berdasarkan judul, penulis, atau filter kategori.</p>
                </div>

                <form method="GET" action="{{ route('anggota.katalog') }}" class="flex flex-wrap gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis..."
                           class="rounded-xl border-slate-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">

                    <select name="kategori_id" class="rounded-xl border-slate-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-emerald-700 text-white text-sm font-semibold rounded-xl hover:bg-emerald-800 transition">
                        Cari
                    </button>
                </form>
            </div>

            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm font-medium">{{ session('error') }}</div>
            @endif

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($buku as $item)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                                <span class="text-xs font-mono text-slate-400">{{ $item->kode_buku }}</span>
                            </div>
                            <h3 class="font-bold text-lg text-slate-900 line-clamp-2 mb-1">{{ $item->judul }}</h3>
                            <p class="text-sm text-slate-600 mb-2">Penulis: <span class="font-medium">{{ $item->penulis }}</span></p>
                            <p class="text-xs text-slate-500 line-clamp-2 mb-4">{{ $item->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>
                        </div>

                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ $item->penerbit->nama_penerbit ?? '-' }} ({{ $item->tahun_terbit }})</span>
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $item->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    Stok: {{ $item->stok }}
                                </span>
                            </div>

                            @if ($item->stok > 0)
                                <form method="POST" action="{{ route('anggota.peminjaman.store') }}">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $item->id }}">
                                    <button type="submit" class="w-full py-2 px-4 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition shadow-sm">
                                        Pinjam Buku Ini
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full py-2 px-4 bg-slate-200 text-slate-500 text-sm font-semibold rounded-xl cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-10 text-center text-slate-500 border border-slate-200">
                        Buku yang dicari tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $buku->links() }}
            </div>
        </div>
    </div>
</x-app-layout>