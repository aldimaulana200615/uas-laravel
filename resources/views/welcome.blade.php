<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PerpusKu — Sistem Informasi Manajemen Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <!-- Navbar Publik -->
    <header class="bg-gradient-to-r from-indigo-950 via-indigo-900 to-blue-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-extrabold text-xl">
                <span class="bg-amber-400 text-indigo-950 p-1.5 rounded-lg">📚</span>
                <span>Perpus<span class="text-amber-400">Ku</span></span>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-indigo-950 font-semibold text-sm hover:bg-amber-300 transition shadow">
                        Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-indigo-100 hover:bg-white/10 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-amber-400 text-indigo-950 font-semibold text-sm hover:bg-amber-300 transition shadow">
                        Daftar Anggota
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 text-xs font-semibold uppercase tracking-wider mb-4">
                    Portal Perpustakaan Digital Kampus
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight mb-4">
                    Jelajahi Ribuan Referensi Ilmu di <span class="text-amber-400">PerpusKu</span>
                </h1>
                <p class="text-indigo-100 text-base sm:text-lg mb-8 leading-relaxed">
                    Cek ketersediaan stok buku secara langsung, ajukan peminjaman hingga 3 judul buku sekaligus, dan pantau jatuh tempo pengembalian dengan mudah.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-amber-400 text-indigo-950 font-bold hover:bg-amber-300 transition shadow-lg">
                        Mulai Pinjam Buku
                    </a>
                    <a href="#katalog" class="px-6 py-3 rounded-xl bg-white/10 border border-white/25 text-white font-semibold hover:bg-white/20 transition">
                        Lihat Koleksi Terbaru
                    </a>
                </div>
            </div>

            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 backdrop-blur border border-white/15 p-6 rounded-2xl">
                    <p class="text-amber-300 text-3xl font-extrabold">{{ \App\Models\Buku::count() }}</p>
                    <p class="text-indigo-100 text-sm mt-1">Judul Buku Terdaftar</p>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 p-6 rounded-2xl">
                    <p class="text-emerald-300 text-3xl font-extrabold">{{ \App\Models\Buku::sum('stok') }}</p>
                    <p class="text-indigo-100 text-sm mt-1">Total Eksemplar Tersedia</p>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 p-6 rounded-2xl">
                    <p class="text-sky-300 text-3xl font-extrabold">{{ \App\Models\Kategori::count() }}</p>
                    <p class="text-indigo-100 text-sm mt-1">Kategori Bidang Ilmu</p>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 p-6 rounded-2xl">
                    <p class="text-rose-300 text-3xl font-extrabold">7 Hari</p>
                    <p class="text-indigo-100 text-sm mt-1">Durasi Pinjam Standar</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Publik -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Koleksi Buku PerpusKu</h2>
                <p class="text-slate-500 text-sm mt-1">Daftar koleksi referensi terbaru yang tersedia untuk dipinjam anggota.</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach(\App\Models\Buku::with(['kategori', 'penerbit'])->latest()->take(6)->get() as $buku)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700">
                                {{ $buku->kategori->nama_kategori ?? '-' }}
                            </span>
                            <span class="text-xs font-mono text-slate-400">{{ $buku->kode_buku }}</span>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 line-clamp-2 mb-1">{{ $buku->judul }}</h3>
                        <p class="text-sm text-slate-600 mb-3">Penulis: <span class="font-medium">{{ $buku->penulis }}</span></p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500">{{ $buku->penerbit->nama_penerbit ?? '-' }} ({{ $buku->tahun_terbit }})</span>
                        <span class="px-2.5 py-1 rounded-full font-bold {{ $buku->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            Stok: {{ $buku->stok }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 text-center py-6 text-sm">
        &copy; {{ date('Y') }} PerpusKu — Sistem Manajemen Perpustakaan Laravel.
    </footer>
</body>
</html>