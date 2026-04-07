<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-MEP Event') }} - Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-200 transition-transform duration-300 transform lg:static lg:translate-x-0"
               :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
            
            <div class="flex flex-col h-full">
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-20 px-8 border-b border-gray-50">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200 group-hover:scale-105 transition-transform">
                            <span class="text-white font-extrabold text-xl">U</span>
                        </div>
                        <div>
                            <span class="block text-lg font-extrabold text-gray-900 leading-none">SI-MEP</span>
                            <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">UVERS</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto py-8 px-6 space-y-1">
                    <div class="pb-4 px-2">
                        <span class="text-[11px] font-extrabold text-gray-400 uppercase tracking-[0.2em]">Menu Utama</span>
                    </div>
                    
                    <x-nav-link-dashboard :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">
                        Dashboard
                    </x-nav-link-dashboard>

                    @hasanyrole('dosen|admin-kemahasiswaan|kaprodi|super-admin')
                    <x-nav-link-dashboard :href="route('events.index')" :active="request()->routeIs('events.*')" icon="calendar">
                        Manajemen Event
                    </x-nav-link-dashboard>
                    @endhasanyrole

                    @hasanyrole('admin-kemahasiswaan|super-admin')
                    <x-nav-link-dashboard :href="route('reports.index')" :active="request()->routeIs('reports.*')" icon="chart">
                        Laporan & Analitik
                    </x-nav-link-dashboard>

                    <div class="pt-8 pb-4 px-2">
                        <span class="text-[11px] font-extrabold text-gray-400 uppercase tracking-[0.2em]">Data Master</span>
                    </div>

                    <x-nav-link-dashboard :href="route('rooms.index')" :active="request()->routeIs('rooms.*')" icon="home">
                        Manajemen Ruangan
                    </x-nav-link-dashboard>

                    <x-nav-link-dashboard :href="route('fakultas.index')" :active="request()->routeIs('fakultas.*')" icon="office">
                        Fakultas
                    </x-nav-link-dashboard>

                    <x-nav-link-dashboard :href="route('prodi.index')" :active="request()->routeIs('prodi.*')" icon="book">
                        Program Studi
                    </x-nav-link-dashboard>

                    <x-nav-link-dashboard :href="route('users.index')" :active="request()->routeIs('users.*')" icon="users">
                        Manajemen User
                    </x-nav-link-dashboard>
                    @endhasanyrole

                    <div class="pt-8 pb-4 px-2">
                        <span class="text-[11px] font-extrabold text-gray-400 uppercase tracking-[0.2em]">Akun & Pengaturan</span>
                    </div>

                    <x-nav-link-dashboard :href="route('profile.edit')" :active="request()->routeIs('profile.*')" icon="user">
                        Profil Saya
                    </x-nav-link-dashboard>
                </nav>

                <!-- Sidebar Footer -->
                <div class="p-6 border-t border-gray-50">
                    <div class="bg-gray-50 rounded-2xl p-4 flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold border-2 border-white shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden" x-cloak></div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50">
            <!-- Topbar -->
            <header class="flex-shrink-0 h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 relative z-10">
                <div class="flex items-center lg:hidden">
                    <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg p-2 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <span class="ml-4 font-bold text-gray-900">Dashboard</span>
                </div>

                <div class="hidden lg:flex items-center space-x-4">
                    @isset($header)
                        {{ $header }}
                    @else
                        <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                    @endisset
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative w-10 h-10 flex items-center justify-center text-gray-400 hover:text-blue-600 bg-gray-50 hover:bg-blue-50 rounded-xl transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 border-2 border-white rounded-full"></span>
                    </button>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-red-600 bg-gray-50 hover:bg-red-50 rounded-xl transition-all" title="Keluar">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-8 lg:p-12">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>