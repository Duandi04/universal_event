<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            Admin <span class="text-indigo-600">Overview</span>
        </h2>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Stat 1: Total Events -->
            <div class="card-premium p-8 group relative border-none shadow-indigo-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-indigo-600 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30 group-hover:rotate-6 transition-all duration-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-xs font-black text-indigo-400 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm">Updated Today</span>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Total Event</p>
                    <h3 class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $totalEvents }}</h3>
                </div>
            </div>

            <!-- Stat 2: Pending Review -->
            <div class="card-premium p-8 group relative border-none shadow-amber-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-amber-500 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-amber-500/30 group-hover:rotate-6 transition-all duration-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-xs font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm">Critical Pack</span>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Menunggu Review</p>
                    <h3 class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $eventsNeedApproval }}</h3>
                </div>
            </div>

            <!-- Stat 3: Total Users -->
            <div class="card-premium p-8 group relative border-none shadow-emerald-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-emerald-600 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-emerald-600/30 group-hover:rotate-6 transition-all duration-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <span class="text-xs font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm">Growth +4%</span>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Total Pengguna</p>
                    <h3 class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $totalUsers }}</h3>
                </div>
            </div>

            <!-- Stat 4: Total Rooms -->
            <div class="card-premium p-8 group relative border-none shadow-rose-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-rose-600 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-rose-600/30 group-hover:rotate-6 transition-all duration-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Total Ruangan</p>
                    <h3 class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $totalRooms }}</h3>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Table -->
            <div class="card-premium lg:col-span-2 p-1 relative border-none shadow-indigo-900/5">
                <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-4 text-slate-800">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm border border-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-lg tracking-tight">Menunggu Persetujuan</h3>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-0.5">Prioritas Review Penyelenggara</p>
                        </div>
                    </div>
                    <a href="{{ route('events.index') }}" class="text-xs font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-[0.2em] transition-colors border-b-2 border-indigo-100 hover:border-indigo-600 pb-1">View Full Log &rarr;</a>
                </div>
                
                <div class="p-4 overflow-x-auto">
                    @if($recentEvents->isEmpty())
                        <div class="p-16 text-center">
                            <div class="mb-6 w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto border border-slate-100/50">
                                <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-slate-400 font-bold mb-2">Semua usulan telah diproses.</p>
                        </div>
                    @else
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-4">Judul Event</th>
                                    <th class="px-6 py-4">Penyelenggara</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($recentEvents as $event)
                                    <tr class="group hover:bg-slate-50/50 transition-all">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100/50 flex items-center justify-center text-indigo-600 font-bold text-xs shrink-0">
                                                    {{ substr($event->title, 0, 2) }}
                                                </div>
                                                <div class="max-w-[200px] truncate">
                                                    <p class="font-black text-slate-900 truncate leading-snug">{{ $event->title }}</p>
                                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $event->category }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 font-bold text-slate-500">
                                            {{ $event->organizer->name }}
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <span class="inline-flex items-center px-4 py-1.5 bg-amber-50 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-full border border-amber-200/50 shadow-sm">
                                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2 animate-pulse"></span>
                                                Review
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <a href="{{ route('events.approval.show', $event) }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-white hover:bg-indigo-600 font-black px-4 py-2 rounded-xl border border-indigo-100 hover:border-indigo-600 transition-all text-[10px] uppercase tracking-widest shadow-sm">
                                                Periksa
                                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <!-- Right: Secondary Info/Actions -->
            <div class="space-y-8 lg:col-span-1">
                <!-- Activity Feed Style Actions -->
                <div class="card-premium p-8 relative border-none shadow-indigo-900/5 bg-slate-900 text-white group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-800 to-transparent opacity-80"></div>
                    <div class="absolute -right-16 -top-16 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none group-hover:scale-150 transition-transform duration-1000"></div>
                    
                    <div class="relative z-10">
                        <h3 class="text-xl font-black mb-1 tracking-tight">Kesehatan Sistem</h3>
                        <p class="text-indigo-300 text-xs font-bold uppercase tracking-[0.2em] mb-8">System Health & Live Monitoring</p>
                        
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.5)] animate-pulse"></div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-[0.65rem] font-black text-indigo-200 uppercase tracking-widest">Database</p>
                                        <span class="text-[10px] font-bold text-emerald-400 uppercase">Online</span>
                                    </div>
                                    <div class="h-1 bg-indigo-900/50 rounded-full overflow-hidden">
                                        <div class="w-[98%] h-full bg-emerald-400"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.5)]"></div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-[0.65rem] font-black text-indigo-200 uppercase tracking-widest">Sertifikat Storage</p>
                                        <span class="text-[10px] font-bold text-emerald-400 uppercase">99.9%</span>
                                    </div>
                                    <div class="h-1 bg-indigo-900/50 rounded-full overflow-hidden">
                                        <div class="w-full h-full bg-emerald-400"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 border-t border-indigo-700/50 pt-8 flex items-center justify-between">
                            <div class="flex -space-x-3">
                                <div class="w-10 h-10 rounded-full border-4 border-indigo-900 bg-indigo-500 flex items-center justify-center text-xs font-black">AD</div>
                                <div class="w-10 h-10 rounded-full border-4 border-indigo-900 bg-amber-500 flex items-center justify-center text-xs font-black">KM</div>
                                <div class="w-10 h-10 rounded-full border-4 border-indigo-900 bg-emerald-500 flex items-center justify-center text-xs font-black">SA</div>
                            </div>
                            <span class="text-[0.65rem] font-black text-indigo-400 uppercase tracking-widest leading-none text-right">3 Admins Active<br><span class="text-indigo-500 font-bold lowercase tracking-normal">last sync: 1m ago</span></span>
                        </div>
                    </div>
                </div>

                <!-- Shortcuts -->
                <div class="card-premium p-8 border-none shadow-indigo-900/5 bg-white">
                    <h4 class="font-black text-slate-800 mb-6 tracking-tight flex items-center">
                        <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        Aksi Cepat
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('users.index') }}" class="group p-4 bg-slate-50 rounded-3xl hover:bg-indigo-600 transition-all duration-500 hover:-translate-y-1">
                            <div class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center mb-3 shadow-sm group-hover:scale-110 group-hover:bg-indigo-500 group-hover:text-white transition-all duration-300">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            </div>
                            <p class="text-xs font-black text-slate-900 group-hover:text-white uppercase tracking-widest leading-none">Add User</p>
                        </a>
                        <a href="{{ route('reports.index') }}" class="group p-4 bg-slate-50 rounded-3xl hover:bg-emerald-600 transition-all duration-500 hover:-translate-y-1">
                            <div class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center mb-3 shadow-sm group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 2v-6m0 10v4a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2m4 0h2"></path></svg>
                            </div>
                            <p class="text-xs font-black text-slate-900 group-hover:text-white uppercase tracking-widest leading-none">Reports</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
