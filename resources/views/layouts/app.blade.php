<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-MEP UVERS') }}</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 overflow-x-hidden" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white transition-all duration-500 ease-in-out lg:translate-x-0 lg:static lg:inset-auto"
               :class="{'translate-x-0 shadow-2xl shadow-indigo-900/50': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            
            <div class="flex flex-col h-full relative overflow-hidden">
                <!-- Sidebar Background Accent -->
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-violet-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="flex items-center justify-between h-24 px-8 relative z-10">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black tracking-tight text-white leading-none">SI-MEP</h1>
                            <span class="text-[0.65rem] font-extrabold tracking-[0.3em] text-indigo-400 uppercase">UVERS Portal</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white transition-colors p-2 hover:bg-white/10 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="flex-1 py-8 px-6 overflow-y-auto custom-scrollbar relative z-10">
                    <nav class="space-y-2">
                        @include('layouts.navigation')
                    </nav>
                </div>
                
                <!-- Bottom Profile Card -->
                <div class="p-6 relative z-10">
                    <div class="bg-white/5 border border-white/5 rounded-3xl p-5 hover:bg-white/10 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-400 font-black text-xl group-hover:rotate-12 transition-transform duration-500">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[0.6rem] font-black text-indigo-400 uppercase tracking-widest truncate">{{ Auth::user()->roles->pluck('name')->first() ?? 'User' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen relative overflow-hidden">
            <!-- Header (Glassmorphism) -->
            <header class="h-24 sticky top-0 z-40 flex items-center justify-between px-8 lg:px-12">
                <div class="absolute inset-0 bg-white/60 backdrop-blur-xl border-b border-white/40 shadow-sm"></div>
                
                <div class="flex items-center gap-6 relative z-10">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 bg-white border border-slate-200 rounded-2xl text-slate-500 hover:text-indigo-600 hover:border-indigo-100 hover:bg-indigo-50/50 transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    @if (isset($header))
                        <div class="font-bold">
                            {{ $header }}
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4 relative z-10">
                    <!-- Portal Button -->
                    <a href="{{ route('public.events.index') }}" target="_blank" class="hidden sm:flex items-center gap-2 group px-5 py-2.5 bg-white border border-slate-200 rounded-2xl hover:border-indigo-100 hover:bg-indigo-50/50 transition-all duration-300 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 group-hover:animate-ping"></span>
                        <span class="text-xs font-black text-slate-500 group-hover:text-indigo-600 uppercase tracking-widest">Portal Publik</span>
                    </a>

                    <!-- User Actions -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 p-1.5 pr-4 bg-white border border-slate-200 rounded-[1.25rem] hover:border-indigo-100 hover:bg-indigo-50/50 transition-all shadow-sm focus:outline-none group">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-bold text-sm group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-bold text-slate-700 hidden lg:block">{{ explode(' ', Auth::user()->name)[0] }}</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-all" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             class="absolute right-0 mt-4 w-56 bg-white rounded-[2rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden z-50 p-2" x-cloak>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 rounded-2xl transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Profil Saya
                            </a>
                            <div class="h-px bg-slate-100 my-1 mx-2"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-rose-500 hover:bg-rose-50 rounded-2xl transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Keluar Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-8 lg:p-12">
                <!-- Notifications Area -->
                <div class="max-w-7xl mx-auto space-y-4 mb-10">
                    @if (session('success'))
                        <div class="p-5 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-3xl flex items-center gap-4 animate-fade-in-up shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                            <div class="w-10 h-10 bg-emerald-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-bold text-sm tracking-tight">{{ session('success') }}</span>
                            <button @click="show = false" class="ml-auto p-2 text-emerald-400 hover:text-emerald-700 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="p-5 bg-rose-50 border border-rose-100 text-rose-800 rounded-3xl flex items-center gap-4 animate-fade-in-up shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                            <div class="w-10 h-10 bg-rose-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-rose-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </div>
                            <span class="font-bold text-sm tracking-tight">{{ session('error') }}</span>
                            <button @click="show = false" class="ml-auto p-2 text-rose-400 hover:text-rose-700 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                        </div>
                    @endif
                </div>

                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition opacity-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             @click="sidebarOpen = false" 
             class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden backdrop-blur-sm shadow-2xl" x-cloak></div>
    </div>
</body>
</html>
