<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-indigo-900 to-blue-800 rounded-2xl p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Dashboard Pustakawan (Admin)</h1>
                    <p class="text-indigo-200 text-sm mt-1">Selamat datang kembali, {{ Auth::user()->name }}. Pantau sirkulasi buku dan anggota PerpusKu.</p>
                </div>
                <a href="{{ route('admin.peminjaman.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-400 text-indigo-950 font-bold text-sm rounded-xl hover:bg-amber-300 transition shadow">
                    + Catat Peminjaman Baru
                </a>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Koleksi Buku</p>
                    <p class="text-3xl font-extrabold text-indigo-700 mt-2">{{ $judulBuku }} <span class="text-sm font-normal text-slate-500">Judul</span></p>
                    <p class="text-xs text-slate-500 mt-1">Total stok fisik: {{ $totalBuku }} eksemplar</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Anggota Aktif</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $totalAnggota }} <span class="text-sm font-normal text-slate-500">Orang</span></p>
                    <p class="text-xs text-slate-500 mt-1">Terdaftar di sistem PerpusKu</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sedang Dipinjam</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $pinjamAktif }} <span class="text-sm font-normal text-slate-500">Transaksi</span></p>
                    <p class="text-xs text-slate-500 mt-1">Sirkulasi peminjaman aktif</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Akumulasi Denda</p>
                    <p class="text-3xl font-extrabold text-rose-600 mt-2">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tarif denda Rp 1.000 / hari terlambat</p>
                </div>
            </div>

            <!-- Tabel Transaksi Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-bold text-slate-800">5 Transaksi Peminjaman Terbaru</h2>
                    <a href="{{ route('admin.peminjaman.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Peminjam</th>
                                <th class="px-6 py-3">Tgl Pinjam</th>
                                <th class="px-6 py-3">Jatuh Tempo</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($transaksiTerbaru as $trx)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-3.5 font-mono font-semibold text-indigo-700">{{ $trx->kode_peminjaman }}</td>
                                    <td class="px-6 py-3.5 font-medium text-slate-800">{{ $trx->anggota->user->name ?? '-' }}</td>
                                    <td class="px-6 py-3.5">{{ $trx->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="px-6 py-3.5">{{ $trx->tanggal_jatuh_tempo->format('d M Y') }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $trx->status === 'dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-700">Rp {{ number_format($trx->total_denda, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada data transaksi peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>