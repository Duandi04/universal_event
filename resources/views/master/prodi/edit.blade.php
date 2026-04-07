<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('prodi.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-indigo-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit <span class="text-indigo-600">Program Studi</span></h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PATCH')
            
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 md:p-14">
                <div class="space-y-8">
                    <div>
                        <label for="fakultas_id" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Pilih Fakultas</label>
                        <select name="fakultas_id" id="fakultas_id" required
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition appearance-none">
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach($fakultas as $f)
                                <option value="{{ $f->id }}" {{ old('fakultas_id', $prodi->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                        @error('fakultas_id') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Nama Program Studi</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $prodi->name) }}" required
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition"
                            placeholder="Contoh: Teknik Informatika">
                        @error('name') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="code" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kode Prodi</label>
                        <input type="text" name="code" id="code" value="{{ old('code', $prodi->code) }}" required
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition"
                            placeholder="Contoh: TI">
                        @error('code') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('prodi.index') }}" class="px-8 py-4 bg-white text-gray-500 font-extrabold rounded-2xl border border-gray-100 hover:bg-gray-50 transition shadow-sm uppercase text-xs tracking-widest">
                    Batal
                </a>
                <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-extrabold rounded-2xl shadow-xl shadow-indigo-500/20 hover:bg-indigo-700 transition transform active:scale-95 flex items-center uppercase text-xs tracking-[0.2em]">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Perbarui Prodi
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>
