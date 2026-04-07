<x-guest-layout>
    <div class="mb-8 text-left">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Konfirmasi <span class="text-blue-600">Keamanan</span></h2>
        <p class="mt-3 text-sm font-bold text-gray-500 leading-relaxed">
            Ini adalah area aman dari aplikasi. Harap konfirmasi kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="w-full py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center justify-center uppercase text-xs tracking-[0.2em]">
                Konfirmasi
            </button>
        </div>
    </form>
</x-guest-layout>
