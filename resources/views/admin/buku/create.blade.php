<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h1 class="text-xl font-bold text-slate-900">Tambah Buku Baru</h1>
                    <p class="text-sm text-slate-500">Lengkapi informasi detail buku untuk ditambahkan ke katalog.</p>
                </div>

                <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Buku</label>
                            <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Contoh: BK-006" required
                                   class="w-full rounded-xl border-slate-300 text-sm">
                            @error('kode_buku') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}" required
                                   class="w-full rounded-xl border-slate-300 text-sm">
                            @error('tahun_terbit') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                        @error('judul') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Penulis</label>
                        <input type="text" name="penulis" value="{{ old('penulis') }}" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                        @error('penulis') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                            <select name="kategori_id" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Penerbit</label>
                            <select name="penerbit_id" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach($penerbit as $pen)
                                    <option value="{{ $pen->id }}" {{ old('penerbit_id') == $pen->id ? 'selected' : '' }}>{{ $pen->nama_penerbit }}</option>
                                @endforeach
                            </select>
                            @error('penerbit_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                            <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required
                                   class="w-full rounded-xl border-slate-300 text-sm">
                            @error('stok') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="sampul" class="block text-sm font-medium text-slate-700 mb-1">Sampul Buku (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" name="sampul" id="sampul" accept=".jpg,.jpeg,.png"
                               class="block w-full text-sm text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('sampul') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('admin.buku.index') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-800">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow">
                            Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>