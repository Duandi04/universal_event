<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit <span class="text-primary-600">Profil Pengguna</span></h1>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">UVERS - Manajemen Akun #{{ $user->id }}</p>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PATCH')
            
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 md:p-12 space-y-8">
                    <!-- Status Indicator -->
                    <div class="flex items-center justify-between p-6 bg-gray-50 rounded-3xl border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Status Akun</p>
                                <p class="text-sm font-bold {{ $user->is_active ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $user->is_active ? 'checked' : '' }}>
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-500/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-primary-600"></div>
                        </label>
                    </div>

                    <!-- Basic Info Section -->
                    <div>
                        <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-8 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center mr-3 text-primary-600">01</span>
                            Informasi Dasar
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="name" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Email Akademik</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-50">

                    <!-- Role & Identity Section -->
                    <div>
                        <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-8 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center mr-3 text-primary-600">02</span>
                            Akses & Keamanan
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="role" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Role / Peran</label>
                                <select name="role" id="role" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ strtoupper($role->name) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <div></div> <!-- Spacer -->

                            <div class="space-y-2">
                                <label for="password" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Password Baru (Kosongkan jika tidak diubah)</label>
                                <input type="password" name="password" id="password"
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="p-8 bg-gray-50 flex items-center justify-between">
                    <p class="text-xs font-bold text-gray-400 italic">Terakhir diperbarui: {{ $user->updated_at->diffForHumans() }}</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('users.index') }}" class="px-8 py-4 text-xs font-black text-gray-500 uppercase tracking-widest hover:text-gray-700 transition">Batal</a>
                        <button type="submit" class="btn-premium bg-primary-700 text-white px-10">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-dashboard-layout>
