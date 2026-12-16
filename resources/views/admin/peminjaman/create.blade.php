<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div class="border-b pb-3">
                    <h1 class="text-xl font-bold text-slate-900">Catat Peminjaman Buku Baru</h1>
                    <p class="text-xs text-slate-500 mt-1">Maksimal 3 judul buku aktif per anggota. Stok buku otomatis berkurang saat disimpan.</p>
                </div>

                @if(session('error')) <div class="p-4 rounded-xl bg-rose-100 text-rose-800 text-sm">{{ session('error') }}</div> @endif

                <form method="POST" action="{{ route('admin.peminjaman.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Anggota Peminjam</label>
                        <select name="anggota_id" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">-- Pilih Anggota Aktif --</option>
                            @foreach($anggota as $agt)
                                <option value="{{ $agt->id }}" {{ old('anggota_id') == $agt->id ? 'selected' : '' }}>
                                    {{ $agt->nim_atau_nik }} - {{ $agt->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Durasi Pinjam (Hari)</label>
                            <input type="number" name="lama_pinjam" value="{{ old('lama_pinjam', 7) }}" min="1" max="14" required class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Buku (Centang 1 sampai 3 buku)</label>
                        <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                            @foreach($buku as $bk)
                                <label class="flex items-center justify-between p-3 hover:bg-slate-50 cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="buku_ids[]" value="{{ $bk->id }}"
                                               {{ in_array($bk->id, old('buku_ids', [])) ? 'checked' : '' }}
                                               class="rounded text-indigo-600 focus:ring-indigo-500">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">{{ $bk->judul }}</p>
                                            <p class="text-xs text-slate-500">{{ $bk->kode_buku }} &bull; {{ $bk->penulis }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">Stok: {{ $bk->stok }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('buku_ids') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
                        <input type="text" name="catatan" value="{{ old('catatan') }}" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t">
                        <a href="{{ route('admin.peminjaman.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>