<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-MEP UVERS') }} | Universiti Portal</title>

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-900 overflow-x-hidden selection:bg-indigo-100 selection:text-indigo-900">

    <!-- Header Navigation -->
    <header class="h-24 sticky top-0 z-50 flex items-center justify-between px-8 lg:px-20" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
        <div class="absolute inset-0 transition-all duration-500" 
             :class="scrolled ? 'bg-white/80 backdrop-blur-xl border-b border-slate-100 shadow-xl shadow-slate-900/5' : 'bg-transparent border-b border-transparent'"></div>
        
        <div class="relative z-10 flex items-center gap-4">
            <a href="/" class="flex items-center gap-4 group">
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30 group-hover:rotate-12 transition-transform duration-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight leading-none group-hover:text-indigo-600 transition-colors">SI-MEP</h1>
                    <span class="text-[0.65rem] font-black tracking-[0.3em] text-slate-400 uppercase">UVERS Portal</span>
                </div>
            </a>
        </div>

        <nav class="hidden md:flex items-center gap-10 relative z-10">
            <a href="{{ route('public.events.index') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-indigo-600 transition-all">Jelajahi Event</a>
            <a href="{{ route('public.verification.page') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-indigo-600 transition-all">Verifikasi</a>
            <div class="h-6 w-px bg-slate-200"></div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-7 py-3.5 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-slate-900/20 hover:bg-slate-800 transition-all hover:-translate-y-1 active:scale-95">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-600 hover:text-indigo-800 transition-all">Masuk Akun</a>
                @endauth
            @endif
        </nav>

        <!-- Mobile Menu Toggle -->
        <button class="md:hidden relative z-10 p-2 text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </header>

    <!-- Main Content -->
    <main class="relative">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-white pt-32 pb-20 relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-indigo-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-8 lg:px-20 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-16 md:gap-12">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h4 class="text-2xl font-black tracking-tight">SI-MEP <span class="text-indigo-500 underline decoration-indigo-500/20 underline-offset-8">UVERS</span></h4>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm mb-10 font-bold">Platform manajemen event resmi Universitas Universal (UVERS) untuk publikasi, pendaftaran, dan verifikasi sertifikat digital secara global.</p>
                    <div class="flex items-center gap-6">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.012 3.855.06 1.061.049 1.78.217 2.42.467.66.257 1.222.602 1.782 1.162.56.56.905 1.122 1.162 1.782.25.64.418 1.359.467 2.42.048 1.07.06 1.425.06 3.855s-.012 2.784-.06 3.855c-.049 1.061-.217 1.78-.467 2.42-.257.66-.602 1.222-1.162 1.782-.56.56-1.122.905-1.782 1.162-.64.25-1.359.418-2.42.467-1.07.048-1.425.06-3.855.06s-2.784-.012-3.855-.06c-1.061-.049-1.78-.217-2.42-.467-.66-.257-1.222-.602-1.782-1.162-.56-.56-.905-1.122-1.162-1.782-.25-.64-.418-1.359-.467-2.42-.048-1.07-.06-1.425-.06-3.855s.012-2.784.06-3.855c.049-1.061.217-1.78.467-2.42.257-.66.602-1.222 1.162-1.782.56-.56 1.122-.905 1.782-1.162.64-.25 1.359-.418 2.42-.467 1.07-.048 1.425-.06 3.855-.06zm0 1.802c-2.39 0-2.674.01-3.616.053-.872.04-1.346.185-1.66.307-.417.162-.714.355-1.026.666-.312.312-.504.609-.666 1.026-.122.314-.266.788-.307 1.66-.043.942-.053 1.226-.053 3.616s.01 2.674.053 3.616c.04 0 .872.185 1.66.307.314.122.788.266 1.66.307.942.043 1.226.053 3.616.053s2.674-.01 3.616-.053c.872-.04 1.346-.185 1.66-.307.417-.162.714-.355 1.026-.666.312-.312.505-.609.666-1.026.122-.314.266-.788.307-1.66.043-.942.053-1.226.053-3.616s-.01-2.674-.053-3.616c-.04-.872-.185-1.346-.307-1.66-.162-.417-.355-.714-.666-1.026-.312-.312-.609-.505-1.026-.666-.314-.122-.788-.266-1.66-.307-.942-.043-1.226-.053-3.616-.053zm0 3.038c2.164 0 3.918 1.754 3.918 3.918s-1.754 3.918-3.918 3.918-3.918-1.754-3.918-3.918 1.754-3.918 3.918-3.918zm0 6.034c1.168 0 2.116-.948 2.116-2.116s-.948-2.116-2.116-2.116-2.116.948-2.116 2.116.948 2.116 2.116 2.116zm5.622-6.94c.42 0 .762.341.762.762s-.341.762-.762.762-.762-.342-.762-.762.342-.762.762-.762z"/></svg></a>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h5 class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 mb-8 leading-none">Akses Cepat</h5>
                    <ul class="space-y-4">
                        <li><a href="{{ route('public.events.index') }}" class="text-[10px] font-black text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Jelajahi Event</a></li>
                        <li><a href="{{ route('public.verification.page') }}" class="text-[10px] font-black text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Verifikasi</a></li>
                        <li><a href="#" class="text-[10px] font-black text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Pusat Bantuan</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h5 class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 mb-8 leading-none">Alamat Kampus</h5>
                    <address class="not-italic">
                        <p class="text-slate-100 font-black text-sm mb-2">Universitas Universal (UVERS)</p>
                        <p class="text-slate-400 text-sm leading-relaxed font-bold">Jl. Pasir Putih, Bengkong<br>Batam, Kepulauan Riau<br>Indonesia</p>
                        <div class="mt-6 space-y-2">
                            <p class="text-[11px] font-black text-indigo-400 underline decoration-indigo-400/20 underline-offset-4">info@uvers.ac.id</p>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] leading-none mt-4">+62 778 - SI-MEP-SYSTEM</p>
                        </div>
                    </address>
                </div>
            </div>

            <div class="mt-24 pt-10 border-t border-white/5 flex flex-col md:flex-row items-center justify-between gap-6">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em]">&copy; {{ date('Y') }} UVERS ACADEMIC SYSTEMS. ALL RIGHTS RESERVED.</p>
                <div class="flex items-center gap-10">
                    <a href="#" class="text-[10px] font-black text-slate-500 hover:text-indigo-400 uppercase tracking-widest transition-colors">Term of Service</a>
                    <a href="#" class="text-[10px] font-black text-slate-500 hover:text-indigo-400 uppercase tracking-widest transition-colors">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

