<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-MEP UVERS') }} | Universiti Portal</title>

    <!-- Styles / Scripts -->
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
                    <span class="text-[0.65rem] font-extrabold tracking-[0.3em] text-slate-400 uppercase">UVERS Portal</span>
                </div>
            </a>
        </div>

        <nav class="hidden md:flex items-center gap-10 relative z-10">
            <a href="{{ route('public.events.index') }}" class="text-xs font-black uppercase tracking-[0.2em] text-slate-500 hover:text-indigo-600 transition-all">Jelajahi Event</a>
            <a href="{{ route('public.verification.page') }}" class="text-xs font-black uppercase tracking-[0.2em] text-slate-500 hover:text-indigo-600 transition-all">Verifikasi</a>
            <div class="h-6 w-px bg-slate-200"></div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-slate-900/20 hover:bg-slate-800 transition-all hover:-translate-y-1 active:scale-95">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-black uppercase tracking-[0.2em] text-indigo-600 hover:text-indigo-800 transition-all">Masuk Akun</a>
                @endauth
            @endif
        </nav>

        <!-- Mobile Menu Toggle (TBD) -->
        <button class="md:hidden relative z-10 p-2 text-slate-500">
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
            <div class="grid grid-cols-1 md:grid-cols-12 gap-16 md:gap-8">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h4 class="text-2xl font-black tracking-tight">SI-MEP <span class="text-indigo-500 underline decoration-indigo-500/20">UVERS</span></h4>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm mb-10 font-medium">Platform manajemen event resmi Universitas Universal (UVERS) untuk publikasi, pendaftaran, dan verifikasi sertifikat digital secara global.</p>
                    <div class="flex items-center gap-6">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="md:col-span-2 offset-md-1">
                    <h5 class="text-xs font-black uppercase tracking-[0.3em] text-indigo-400 mb-8 leading-none">Akses Cepat</h5>
                    <ul class="space-y-4">
                        <li><a href="{{ route('public.events.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Jelajahi Event</a></li>
                        <li><a href="{{ route('public.verification.page') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Verifikasi</a></li>
                        <li><a href="#" class="text-xs font-bold text-slate-400 hover:text-white transition-colors tracking-widest uppercase">Pusat Bantuan</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h5 class="text-xs font-black uppercase tracking-[0.3em] text-indigo-400 mb-8 leading-none">Alamat Kampus</h5>
                    <address class="not-italic">
                        <p class="text-slate-100 font-black text-sm mb-2">Universitas Universal (UVERS)</p>
                        <p class="text-slate-400 text-sm leading-relaxed font-medium">Jl. Pasir Putih, Bengkong<br>Batam, Kepulauan Riau<br>Indonesia</p>
                        <div class="mt-6 space-y-2">
                            <p class="text-xs font-bold text-indigo-400 underline decoration-indigo-400/20">info@uvers.ac.id</p>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none">+62 778 - SI-MEP-SYSTEM</p>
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
