<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Tambah <span class="text-primary-600">Pengguna Baru</span></h1>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">Manajemen Akses SI-MEP UVERS</p>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 md:p-12 space-y-8">
                    <!-- Basic Info Section -->
                    <div>
                        <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-8 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center mr-3 text-primary-600">01</span>
                            Informasi Dasar
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="name" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Email Akademik</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-50">

                    <!-- Role & Security Section -->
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
                                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ strtoupper($role->name) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <div></div> <!-- Spacer -->

                            <div class="space-y-2">
                                <label for="password" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Password</label>
                                <input type="password" name="password" id="password" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                    class="block w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-gray-900 font-bold focus:ring-4 focus:ring-primary-500/10 transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="p-8 bg-gray-50 flex items-center justify-between">
                    <p class="text-xs font-bold text-gray-400 italic">Pastikan data yang dimasukkan sudah sesuai dengan basis data universitas.</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('users.index') }}" class="px-8 py-4 text-xs font-black text-gray-500 uppercase tracking-widest hover:text-gray-700 transition">Batal</a>
                        <button type="submit" class="btn-premium bg-primary-700 text-white px-10">
                            Simpan Pengguna
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-dashboard-layout>
