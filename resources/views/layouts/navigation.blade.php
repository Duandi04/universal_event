@php
    $navItems = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />'],
        ['route' => 'events.index', 'label' => 'Manajemen Event', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'permission' => 'viewAny-App\Models\Event'],
        ['route' => 'users.index', 'label' => 'Manajemen Pengguna', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />', 'role' => 'super-admin|admin-kemahasiswaan'],
        ['route' => 'rooms.index', 'label' => 'Manajemen Ruangan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />'],
    ];

    $reportItems = [
        ['route' => 'reports.index', 'label' => 'Laporan Event', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />', 'role' => 'super-admin|admin-kemahasiswaan|kaprodi'],
    ];

    $publicItems = [
        ['route' => 'public.verification.page', 'label' => 'Verifikasi Sertifikat', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />'],
    ];
@endphp

<div class="space-y-8">
    <!-- Main Group -->
    <div class="space-y-1">
        @foreach($navItems as $item)
            @if(!isset($item['permission']) && !isset($item['role']) || 
                isset($item['permission']) && Auth::user()->can(explode('-', $item['permission'])[0], str_replace('-', '\\', $item['permission'])) ||
                isset($item['role']) && Auth::user()->hasAnyRole(explode('|', $item['role'])))
                
                <a href="{{ route($item['route']) }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/30 font-bold' : 'text-slate-400 hover:text-white hover:bg-white/5 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="text-sm tracking-wide">{{ $item['label'] }}</span>
                    @if(request()->routeIs($item['route']))
                        <div class="ml-auto w-1.5 h-6 bg-white/20 rounded-full blur-[1px]"></div>
                    @endif
                </a>
            @endif
        @endforeach
    </div>

    <!-- Reports Group -->
    @role('super-admin|admin-kemahasiswaan|kaprodi')
    <div class="space-y-4">
        <p class="px-4 text-[0.65rem] font-black text-indigo-400 uppercase tracking-[0.3em]">Insights</p>
        <div class="space-y-1">
            @foreach($reportItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/30 font-bold' : 'text-slate-400 hover:text-white hover:bg-white/5 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="text-sm tracking-wide">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endrole

    <!-- Public Group -->
    <div class="space-y-4">
        <p class="px-4 text-[0.65rem] font-black text-indigo-400 uppercase tracking-[0.3em]">Eksternal</p>
        <div class="space-y-1">
            @foreach($publicItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/30 font-bold' : 'text-slate-400 hover:text-white hover:bg-white/5 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="text-sm tracking-wide">{{ $item['label'] }}</span>
                </a>
            @endforeach
            <a href="/" target="_blank" class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 text-slate-400 hover:text-white hover:bg-white/5 font-semibold">
                <svg class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                <span class="text-sm tracking-wide">Buka Portal Utama</span>
            </a>
        </div>
    </div>
</div>
