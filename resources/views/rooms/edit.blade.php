<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('rooms.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-blue-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit <span class="text-blue-600">Ruangan</span></h1>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('rooms.update', $room->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PATCH')
            
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 md:p-14">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- Basic Info -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-extrabold text-gray-900 flex items-center">
                            <span class="w-1.5 h-6 bg-blue-600 rounded-full mr-3"></span>
                            Informasi Dasar
                        </h3>
                        
                        <div>
                            <label for="name" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Nama Ruangan / Venue</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $room->name) }}" required
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition"
                                placeholder="Contoh: Aula Serbaguna UVERS">
                            @error('name') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kode Ruangan</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $room->code) }}" required
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition"
                                placeholder="Contoh: AULA-01">
                            @error('code') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Location & Capacity -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-extrabold text-gray-900 flex items-center">
                            <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span>
                            Lokasi & Kapasitas
                        </h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="building" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Gedung</label>
                                <input type="text" name="building" id="building" value="{{ old('building', $room->building) }}"
                                    class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition"
                                    placeholder="Gedung A">
                            </div>
                            <div>
                                <label for="floor" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Lantai</label>
                                <input type="text" name="floor" id="floor" value="{{ old('floor', $room->floor) }}"
                                    class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition"
                                    placeholder="2">
                            </div>
                        </div>

                        <div>
                            <label for="capacity" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kapasitas Maksimal</label>
                            <div class="relative">
                                <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $room->capacity) }}" required min="0"
                                    class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition">
                                <span class="absolute right-6 top-1/2 -translate-y-1/2 text-xs font-extrabold text-gray-400 uppercase">Kursi</span>
                            </div>
                            @error('capacity') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-10 border-t border-gray-50">
                    <label class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-6 leading-none">Fasilitas Ruangan (Pisahkan dengan koma)</label>
                    <div class="relative">
                        <textarea name="facilities_input" id="facilities_input" rows="2"
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition"
                            placeholder="AC, Projector, Sound System, WiFi...">{{ old('facilities_input', $room->facilities ? implode(', ', $room->facilities) : '') }}</textarea>
                        <p class="mt-3 text-[10px] text-gray-400 font-bold uppercase tracking-wider italic">*Fasilitas akan dikonversi menjadi tag otomatis saat disimpan</p>
                    </div>
                </div>

                <div class="mt-10 flex items-center p-6 bg-blue-50/50 rounded-2xl border border-blue-100">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                        class="w-6 h-6 text-blue-600 bg-white border-blue-200 rounded-lg focus:ring-blue-500">
                    <label for="is_active" class="ml-4 text-sm font-bold text-blue-700">Ruangan siap digunakan (Aktifkan status)</label>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('rooms.index') }}" class="px-8 py-4 bg-white text-gray-500 font-extrabold rounded-2xl border border-gray-100 hover:bg-gray-50 transition shadow-sm uppercase text-xs tracking-widest">
                    Batal
                </a>
                <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center uppercase text-xs tracking-[0.2em]">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Perbarui Ruangan
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>
