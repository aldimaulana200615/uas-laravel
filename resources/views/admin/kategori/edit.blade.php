<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h1 class="text-xl font-bold text-slate-900 border-b pb-3">Edit Kategori Buku</h1>
                <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                        <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                        @error('nama_kategori') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-3 border-t">
                        <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-700 text-white text-sm font-semibold rounded-xl">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>