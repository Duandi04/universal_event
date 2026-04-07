<x-guest-layout>
    <div class="mb-8 text-left">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Lupa <span class="text-blue-600">Kata Sandi?</span></h2>
        <p class="mt-3 text-sm font-bold text-gray-500 leading-relaxed">
            Sebutkan alamat email Anda dan kami akan mengirimkan tautan penyetelan ulang kata sandi yang memungkinkan Anda memilih yang baru.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 leading-none">Email Universitas (@uvers.ac.id)</label>
            <div class="relative">
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                    class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition" 
                    placeholder="nama@uvers.ac.id">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="w-full py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center justify-center uppercase text-xs tracking-[0.2em]">
                Kirim Link Reset
            </button>
        </div>
    </form>
    
    <div class="mt-10 pt-8 border-t border-gray-100 text-center">
        <a href="{{ route('login') }}" class="text-xs font-extrabold text-blue-600 hover:underline uppercase tracking-widest leading-none">
            Kembali ke Login
        </a>
    </div>
</x-guest-layout>
