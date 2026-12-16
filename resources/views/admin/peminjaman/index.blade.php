<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Sirkulasi Peminjaman & Pengembalian</h1>
                    <p class="text-sm text-slate-500">Kelola transaksi peminjaman aktif dan proses pengembalian buku (Denda Rp 1.000/hari).</p>
                </div>
                <a href="{{ route('admin.peminjaman.create') }}" class="px-4 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow">
                    + Catat Peminjaman Baru
                </a>
            </div>

            @if(session('success')) <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm font-medium">{{ session('error') }}</div> @endif

            <!-- Filter Status -->
            <div class="flex gap-2">
                <a href="{{ route('admin.peminjaman.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-indigo-700 text-white' : 'bg-white text-slate-600 border' }}">Semua</a>
                <a href="{{ route('admin.peminjaman.index', ['status' => 'dipinjam']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'dipinjam' ? 'bg-amber-500 text-white' : 'bg-white text-slate-600 border' }}">Sedang Dipinjam</a>
                <a href="{{ route('admin.peminjaman.index', ['status' => 'dikembalikan']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'dikembalikan' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border' }}">Sudah Dikembalikan</a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3">Kode Transaksi</th>
                                <th class="px-5 py-3">Anggota</th>
                                <th class="px-5 py-3">Daftar Buku</th>
                                <th class="px-5 py-3">Pinjam & Jatuh Tempo</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Denda</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($peminjaman as $trx)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3.5 font-mono font-bold text-indigo-700">{{ $trx->kode_peminjaman }}</td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-bold text-slate-900">{{ $trx->anggota->user->name ?? '-' }}</p>
                                        <p class="text-xs text-slate-500">{{ $trx->anggota->nim_atau_nik ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <ul class="list-disc list-inside text-xs space-y-0.5 text-slate-700">
                                            @foreach($trx->buku as $bk)
                                                <li>{{ $bk->judul }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs">
                                        <p>Pinjam: <span class="font-semibold">{{ $trx->tanggal_pinjam->format('d M Y') }}</span></p>
                                        <p class="{{ $trx->status === 'dipinjam' && now()->gt($trx->tanggal_jatuh_tempo) ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                            Tempo: {{ $trx->tanggal_jatuh_tempo->format('d M Y') }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $trx->status === 'dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-slate-800">
                                        Rp {{ number_format($trx->total_denda, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @if($trx->status === 'dipinjam')
                                            <form action="{{ route('admin.peminjaman.kembalikan', $trx) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku dan hitung denda otomatis?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                                                    Proses Kembali
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Selesai ({{ $trx->tanggal_kembali?->format('d/m/Y') }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">Belum ada data transaksi peminjaman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">{{ $peminjaman->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>