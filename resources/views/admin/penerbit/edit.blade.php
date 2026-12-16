<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h1 class="text-xl font-bold text-slate-900 border-b pb-3">Edit Data Penerbit</h1>
                <form method="POST" action="{{ route('admin.penerbit.update', $penerbit) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerbit</label>
                        <input type="text" name="nama_penerbit" value="{{ old('nama_penerbit', $penerbit->nama_penerbit) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                        @error('nama_penerbit') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kota</label>
                            <input type="text" name="kota" value="{{ old('kota', $penerbit->kota) }}" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $penerbit->telepon) }}" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-3 border-t">
                        <a href="{{ route('admin.penerbit.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-700 text-white text-sm font-semibold rounded-xl">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>