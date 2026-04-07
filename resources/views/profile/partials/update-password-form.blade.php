<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-8">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kata Sandi Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition">
            @error('current_password', 'updatePassword') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kata Sandi Baru</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition">
            @error('password', 'updatePassword') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Konfirmasi Kata Sandi Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-gray-900 transition">
            @error('password_confirmation', 'updatePassword') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-extrabold rounded-2xl shadow-xl shadow-indigo-500/20 hover:bg-indigo-700 transition transform active:scale-95 flex items-center uppercase text-xs tracking-[0.2em]">
                Simpan Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-black text-green-600 uppercase tracking-widest"
                >Berhasil Disimpan.</p>
            @endif
        </div>
    </form>
</section>
