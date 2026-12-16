<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Riwayat & Status Peminjaman Saya</h1>
                    <p class="text-sm text-slate-500">Pantau tanggal jatuh tempo agar terhindar dari denda keterlambatan (Rp 1.000/hari).</p>
                </div>
                <a href="{{ route('anggota.katalog') }}" class="px-4 py-2 bg-emerald-700 text-white text-sm font-semibold rounded-xl hover:bg-emerald-800">
                    + Pinjam Buku Lain
                </a>
            </div>

            @if(session('success')) <div class="p-4 rounded-xl bg-emerald-100 text-emerald-800 text-sm font-medium">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm font-medium">{{ session('error') }}</div> @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Buku yang Dipinjam</th>
                                <th class="px-6 py-3">Tgl Pinjam</th>
                                <th class="px-6 py-3">Jatuh Tempo</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($peminjaman as $trx)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-mono font-bold text-indigo-700">{{ $trx->kode_peminjaman }}</td>
                                    <td class="px-6 py-4">
                                        <ul class="list-disc list-inside text-slate-800 font-medium">
                                            @foreach($trx->buku as $bk)
                                                <li>{{ $bk->judul }} ({{ $bk->pivot->jumlah }} eks)</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="px-6 py-4">{{ $trx->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-semibold {{ $trx->status === 'dipinjam' && now()->gt($trx->tanggal_jatuh_tempo) ? 'text-rose-600' : 'text-slate-700' }}">
                                        {{ $trx->tanggal_jatuh_tempo->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $trx->status === 'dipinjam' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold">Rp {{ number_format($trx->total_denda, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">Anda belum pernah melakukan peminjaman buku.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">{{ $peminjaman->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>