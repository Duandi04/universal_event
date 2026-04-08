<x-guest-layout>
    <div class="mb-10 text-center">
        <h4 class="text-2xl font-black text-slate-800 tracking-tight leading-none group-hover:text-indigo-600 transition-colors">Selamat Datang</h4>
        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-2">Masuk ke akun SI-MEP UVERS Anda</p>
    </div>

    @if (session('status'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px] font-black uppercase tracking-widest rounded-2xl shadow-sm animate-fade-in-up">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="group">
            <x-input-label for="email" value="Email Akademik" class="label-premium" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="input-premium pl-14" placeholder="nama@uvers.ac.id">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-3 text-[11px] font-black uppercase tracking-widest text-rose-500" />
        </div>

        <!-- Password -->
        <div class="group">
            <div class="flex justify-between items-center mb-2">
                <x-input-label for="password" value="Password" class="label-premium mb-0" />
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-black text-indigo-500 hover:text-indigo-700 uppercase tracking-widest transition-colors" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="input-premium pl-14" placeholder="••••••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-3 text-[11px] font-black uppercase tracking-widest text-rose-500" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-slate-200 text-indigo-600 focus:ring-indigo-500/20 transition-all cursor-pointer">
            <label for="remember_me" class="ml-3 text-[11px] font-black text-slate-400 uppercase tracking-widest cursor-pointer select-none">Ingat Sesi Saya</label>
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-premium btn-indigo w-full h-16 text-xs">
                Masuk Sekarang
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </button>
        </div>
    </form>
</x-guest-layout>

