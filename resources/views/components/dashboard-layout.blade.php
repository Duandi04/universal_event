<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-MEP Event') }} - Dashboard</title>

    <!-- Scripts / Styles -->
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
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-80 bg-white text-slate-600 transition-all duration-500 ease-in-out lg:static lg:translate-x-0 border-r border-slate-100 shadow-sm"
               :class="{'translate-x-0 shadow-2xl shadow-indigo-900/10': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            
            <div class="flex flex-col h-full relative overflow-hidden">
                <!-- Sidebar Background Accent -->
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-50 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-indigo-50/50 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-24 px-8 relative z-10">
                    <a href="/" class="flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black tracking-tight text-white leading-none">SI-MEP</h1>
                            <span class="text-[0.65rem] font-black tracking-[0.3em] text-indigo-400 uppercase">UVERS Portal</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white transition-colors p-2 hover:bg-white/10 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 py-10 px-6 overflow-y-auto custom-scrollbar relative z-10 space-y-9">
                    <div>
                        <span class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 block">Akses Utama</span>
                        <div class="space-y-1">
                            <x-nav-link-dashboard :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">
                                Ringkasan Dasbor
                            </x-nav-link-dashboard>
                        </div>
                    </div>

                    @hasanyrole('dosen|admin-kemahasiswaan|kaprodi|super-admin')
                    <div>
                        <span class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 block">Manajemen Event</span>
                        <div class="space-y-1">
                            <x-nav-link-dashboard :href="route('events.index')" :active="request()->routeIs('events.*')" icon="calendar">
                                Daftar Kegiatan
                            </x-nav-link-dashboard>
                        </div>
                    </div>
                    @endhasanyrole

                    @hasanyrole('admin-kemahasiswaan|super-admin')
                    <div>
                        <span class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 block">Infrastruktur</span>
                        <div class="space-y-1">
                            <x-nav-link-dashboard :href="route('rooms.index')" :active="request()->routeIs('rooms.*')" icon="home">
                                Manajemen Ruangan
                            </x-nav-link-dashboard>
                            <x-nav-link-dashboard :href="route('fakultas.index')" :active="request()->routeIs('fakultas.*')" icon="office">
                                Data Fakultas
                            </x-nav-link-dashboard>
                            <x-nav-link-dashboard :href="route('prodi.index')" :active="request()->routeIs('prodi.*')" icon="book">
                                Program Studi
                            </x-nav-link-dashboard>
                        </div>
                    </div>

                    <div>
                        <span class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 block">Kontrol Sistem</span>
                        <div class="space-y-1">
                            <x-nav-link-dashboard :href="route('users.index')" :active="request()->routeIs('users.*')" icon="users">
                                Hak Akses Pengguna
                            </x-nav-link-dashboard>
                            <x-nav-link-dashboard :href="route('reports.index')" :active="request()->routeIs('reports.*')" icon="chart">
                                Analisis Strategis
                            </x-nav-link-dashboard>
                        </div>
                    </div>
                    @endhasanyrole

                    <div>
                        <span class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 block">Akses Publik</span>
                        <div class="space-y-1">
                            <x-nav-link-dashboard :href="route('public.events.index')" :active="request()->routeIs('public.events.*')" icon="globe">
                                Portal Event Publik
                            </x-nav-link-dashboard>
                            <x-nav-link-dashboard :href="route('public.verification.page')" :active="request()->routeIs('public.verification.*')" icon="shield">
                                Verifikasi Sertifikat
                            </x-nav-link-dashboard>
                        </div>
                    </div>
                </nav>

                <!-- Sidebar Footer -->
                <div class="p-6 relative z-10">
                    <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-5 hover:bg-indigo-100 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xl group-hover:rotate-12 transition-transform duration-500 shadow-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[0.6rem] font-black text-indigo-500 uppercase tracking-widest truncate">{{ Auth::user()->roles->pluck('name')->first() ?? 'Pengguna' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition opacity-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden backdrop-blur-sm shadow-2xl" x-cloak></div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            <!-- Header (Glassmorphism) -->
            <header class="h-24 sticky top-0 z-40 flex items-center justify-between px-8 lg:px-12">
                <div class="absolute inset-0 bg-white/60 backdrop-blur-xl border-b border-white/40 shadow-sm"></div>
                
                <div class="flex items-center gap-6 relative z-10">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 bg-white border border-slate-200 rounded-2xl text-slate-500 hover:text-indigo-600 transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    @isset($header)
                        <div class="lg:ml-2">
                            {{ $header }}
                        </div>
                    @endisset
                </div>

                <div class="flex items-center gap-4 relative z-10">
                    <!-- Notifications -->
                    <button class="relative w-12 h-12 flex items-center justify-center bg-white border border-slate-200 rounded-2xl text-slate-400 hover:text-indigo-600 hover:border-indigo-100 hover:bg-indigo-50/50 transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-3.5 right-3.5 w-2 h-2 bg-rose-500 border-2 border-white rounded-full"></span>
                    </button>

                    <!-- User Menu Toggle -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 p-1.5 pr-4 bg-white border border-slate-200 rounded-2xl hover:border-indigo-100 hover:bg-indigo-50/50 transition-all shadow-sm group">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-black text-sm group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-bold text-slate-700 hidden sm:block">{{ explode(' ', Auth::user()->name)[0] }}</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             class="absolute right-0 mt-4 w-56 bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-50 p-2" x-cloak>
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

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-8 lg:p-12 animate-fade-in-up">
                <div class="max-w-7xl mx-auto pb-20">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>