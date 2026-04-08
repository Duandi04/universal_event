<x-dashboard-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Pusat <span class="text-indigo-600">Kendali Utama</span></h1>
            <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Statistik operasional dan efisiensi sistem universitas</p>
        </div>
    </x-slot>

    <div class="space-y-12 animate-fade-in-up">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-premium p-8 group relative border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-indigo-600 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-indigo-600/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Kegiatan Aktif</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalEvents }}</h3>
                </div>
            </div>

            <div class="card-premium p-8 group relative border-none shadow-emerald-900/5 hover:shadow-emerald-500/10 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-emerald-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-emerald-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Total Peserta</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalUsers }}</h3>
                </div>
            </div>

            <div class="card-premium p-8 group relative border-none shadow-amber-900/5 hover:shadow-amber-500/10 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-amber-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-amber-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Efisiensi Sistem</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">98.4<span class="text-lg">%</span></h3>
                </div>
            </div>

            <div class="card-premium p-8 group relative border-none shadow-rose-900/5 hover:shadow-rose-500/10 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-rose-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-rose-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Latensi Server</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">24<span class="text-lg">ms</span></h3>
                </div>
            </div>
        </div>

        <!-- Management Tools -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <a href="{{ route('events.index') }}" class="group relative bg-slate-900 text-white rounded-[2.5rem] p-12 transition-all duration-700 hover:-translate-y-3 shadow-2xl shadow-indigo-900/40 border border-white/5 overflow-hidden">
                <div class="absolute -right-24 -top-24 w-72 h-72 bg-indigo-600/30 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-1000"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-black mb-2 tracking-tight leading-none text-white">Kelola Registri</h3>
                        <p class="text-indigo-400 text-[10px] font-black uppercase tracking-[0.3em] mb-0 leading-none">Akses kontrol kegiatan dan validasi operasional</p>
                    </div>
                    <div class="w-20 h-20 bg-white/5 rounded-[2rem] flex items-center justify-center backdrop-blur-3xl border border-white/10 group-hover:bg-indigo-600 group-hover:rotate-12 group-hover:scale-110 shadow-xl transition-all duration-700">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01m-.01 4h.01"></path></svg>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('reports.index') }}" class="card-premium p-12 flex items-center justify-between group h-full bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-700">
                <div>
                    <h3 class="text-3xl font-black text-slate-800 mb-2 tracking-tight leading-none group-hover:text-indigo-600 transition-colors">Laporan Strategis</h3>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-0 leading-none">Analisis data mendalam dan performa institusi</p>
                </div>
                <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2rem] flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 group-hover:-rotate-12 group-hover:scale-110 shadow-sm transition-all duration-700">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </a>
        </div>

        <!-- System Audit Log Section -->
        <div class="card-premium border-none shadow-indigo-900/5 p-1 bg-slate-50/50">
            <div class="p-10 border-b border-white bg-white rounded-t-[1.95rem] flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-2xl shadow-slate-900/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-black text-xl text-slate-900 tracking-tight leading-none mb-2">Log Aktivitas Sistem</h3>
                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-0.5 leading-none">Pemantauan siklus operasional sistem secara real-time</p>
                    </div>
                </div>
            </div>
            
            <div class="p-8 overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-6">Operator</th>
                            <th class="px-6 py-6">Tindakan</th>
                            <th class="px-6 py-6 text-center">Stempel Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($auditLogs as $log)
                            <tr class="group hover:bg-white transition-all duration-500">
                                <td class="px-6 py-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 font-black text-xs group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                                            {{ substr($log->user->name ?? 'SYS', 0, 2) }}
                                        </div>
                                        <p class="font-black text-slate-900 text-sm leading-none">{{ $log->user->name ?? 'Sistem' }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-8">
                                    <span class="px-4 py-1.5 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-lg border border-slate-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-8 text-center">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $log->created_at->diffForHumans() }}</p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-10 border-t border-slate-100 text-center bg-white rounded-b-[1.95rem]">
                <a href="#" class="text-[9px] font-black text-slate-400 hover:text-indigo-600 uppercase tracking-[0.4em] transition-all leading-none group">
                    Sinkronisasi Log Lengkap <span class="inline-block group-hover:translate-x-2 transition-transform">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</x-dashboard-layout>
