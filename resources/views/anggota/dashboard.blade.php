<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-emerald-800 to-teal-700 rounded-2xl p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Halo, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-emerald-100 text-sm mt-1">NIM/NIK: {{ $anggota->nim_atau_nik ?? '-' }} &bull; Status Keanggotaan: <span class="font-bold underline">{{ $anggota->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></p>
                </div>
                <a href="{{ route('anggota.katalog') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-400 text-slate-950 font-bold text-sm rounded-xl hover:bg-amber-300 transition shadow">
                    Jelajahi Katalog Buku &rarr;
                </a>
            </div>

            <!-- Kartu Kuota Peminjaman -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Buku Sedang Dipinjam</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $jumlahBukuDipinjam }} <span class="text-sm font-normal text-slate-500">Buku</span></p>
                    <p class="text-xs text-slate-500 mt-1">Batas maksimal 3 buku aktif</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sisa Kuota Pinjam</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $sisaKuota }} <span class="text-sm font-normal text-slate-500">Buku</span></p>
                    <p class="text-xs text-slate-500 mt-1">Siap digunakan untuk peminjaman baru</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Riwayat Transaksi</p>
                    <p class="text-3xl font-extrabold text-indigo-700 mt-2">{{ $riwayatPinjam->count() }} <span class="text-sm font-normal text-slate-500">Transaksi</span></p>
                    <p class="text-xs text-slate-500 mt-1">Semua riwayat peminjaman Anda</p>
                </div>
            </div>

            <!-- Peminjaman Aktif Anggota -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-bold text-slate-800">Buku yang Sedang Anda Pinjam</h2>
                    <a href="{{ route('anggota.peminjaman.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat Riwayat Lengkap &rarr;</a>
                </div>
                <div class="p-6">
                    @forelse($pinjamanAktif as $pinjam)
                        <div class="border border-amber-200 bg-amber-50/60 rounded-xl p-4 mb-3 last:mb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-xs font-mono font-bold text-indigo-700">{{ $pinjam->kode_peminjaman }}</span>
                                <ul class="mt-1 list-disc list-inside text-sm font-semibold text-slate-800">
                                    @foreach($pinjam->buku as $bk)
                                        <li>{{ $bk->judul }} ({{ $bk->pivot->jumlah }} eks)</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="text-sm sm:text-right">
                                <p class="text-slate-500 text-xs">Jatuh Tempo:</p>
                                <p class="font-bold {{ now()->gt($pinjam->tanggal_jatuh_tempo) ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ $pinjam->tanggal_jatuh_tempo->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-4">Anda tidak memiliki peminjaman aktif saat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>