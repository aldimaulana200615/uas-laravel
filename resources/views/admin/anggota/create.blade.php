<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-2xl mx-auto px-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h1 class="text-xl font-bold text-slate-900 border-b pb-3">Tambah Anggota Baru</h1>
                <form method="POST" action="{{ route('admin.anggota.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email Login</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Password Awal</label>
                            <input type="password" name="password" required class="w-full rounded-xl border-slate-300 text-sm">
                            @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">NIM / NIK</label>
                            <input type="text" name="nim_atau_nik" value="{{ old('nim_atau_nik') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                            @error('nim_atau_nik') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                            @error('no_hp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Status Keanggotaan</label>
                            <select name="status_aktif" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" required class="w-full rounded-xl border-slate-300 text-sm">{{ old('alamat') }}</textarea>
                        @error('alamat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-3 pt-3 border-t">
                        <a href="{{ route('admin.anggota.index') }}" class="px-4 py-2 text-sm text-slate-600">Batal</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-700 text-white text-sm font-semibold rounded-xl">Simpan Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>