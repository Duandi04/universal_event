<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SI-MEP') }} | Authentication</title>

        <!-- Scripts / Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- AlpineJS -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-[#f8fafc] text-slate-900 min-vh-screen flex items-center justify-center p-6 relative overflow-hidden">
        
        <!-- Background Accents -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-violet-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="w-full max-w-md relative z-10 animate-fade-in-up">
            <!-- Brand Identity -->
            <div class="text-center mb-10">
                <a href="/" class="inline-flex flex-col items-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-[1.5rem] flex items-center justify-center text-white shadow-2xl shadow-indigo-600/30 group-hover:scale-110 transition-transform duration-500 mb-6">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-slate-900 group-hover:text-indigo-600 transition-colors">SI-MEP <span class="text-indigo-600">UVERS</span></h1>
                    <span class="text-[0.65rem] font-black tracking-[0.4em] text-slate-400 uppercase mt-2">Sistem Informasi Event</span>
                </a>
            </div>

            <!-- Content Card -->
            <div class="card-premium p-10 md:p-12">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="text-center mt-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">&copy; {{ date('Y') }} Tim IT UVERS &bull; UNIVERSITAS UNIVERSAL</p>
            </div>
        </div>
    </body>
</html>

