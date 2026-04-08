<x-dashboard-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Pusat <span class="text-indigo-600">Informasi</span></h1>
            <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Pemantauan aktivitas strategis dan metrik operasional univiersitas</p>
        </div>
    </x-slot>

    <div class="space-y-12 animate-fade-in-up">
        <!-- Dashboard Stats Cluster -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-premium p-8 group border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-indigo-600 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-indigo-600/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Kegiatan Aktif</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalEvents }}</h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-emerald-900/5 hover:shadow-emerald-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-emerald-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-emerald-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Pendaftaran</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalRegistrations }}</h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-amber-900/5 hover:shadow-amber-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-amber-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-amber-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Kesehatan Sistem</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">100<span class="text-lg">%</span></h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-rose-900/5 hover:shadow-rose-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-rose-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-rose-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Waktu Server</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ now()->format('H:i') }}</h3>
            </div>
        </div>

        <!-- System Tools & Feed -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Operator Tools -->
            <div class="lg:col-span-4 space-y-8">
                <h4 class="text-2xl font-black text-slate-800 tracking-tight leading-none mb-4">Alat Operasional</h4>
                <div class="space-y-4">
                    <a href="{{ route('events.index') }}" class="card-premium p-6 bg-white border-none shadow-indigo-900/5 hover:translate-x-2 transition-all duration-500 flex items-center justify-between group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-indigo-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </div>
                            <span class="font-black text-slate-700 text-xs uppercase tracking-widest leading-none group-hover:text-indigo-600 transition-colors">Analisis Data</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </a>

                    <a href="{{ route('events.index') }}" class="card-premium p-6 bg-white border-none shadow-indigo-900/5 hover:translate-x-2 transition-all duration-500 flex items-center justify-between group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-indigo-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            </div>
                            <span class="font-black text-slate-700 text-xs uppercase tracking-widest leading-none group-hover:text-indigo-600 transition-colors">Monitor Kehadiran</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="lg:col-span-8 space-y-8">
                <h4 class="text-2xl font-black text-slate-800 tracking-tight leading-none mb-4">Riwayat Aktivitas Strategis</h4>
                <div class="card-premium border-none shadow-indigo-900/5 p-2 bg-slate-50/50">
                    <div class="bg-white rounded-[1.95rem] overflow-hidden">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                                <tr>
                                    <th class="px-8 py-6">Inisiatif Terakhir</th>
                                    <th class="px-8 py-6">Kategori</th>
                                    <th class="px-8 py-6 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($recentEvents as $event)
                                    <tr class="group hover:bg-slate-50/30 transition-all duration-500">
                                        <td class="px-8 py-7">
                                            <p class="font-black text-slate-900 group-hover:text-indigo-600 transition-colors leading-none mb-1">{{ Str::limit($event->title, 40) }}</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ $event->organizer->name }}</p>
                                        </td>
                                        <td class="px-8 py-7">
                                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[8px] font-black uppercase tracking-widest rounded-lg border border-slate-200">{{ $event->category }}</span>
                                        </td>
                                        <td class="px-8 py-7 text-center">
                                            <span class="text-[9px] font-black uppercase tracking-widest text-indigo-600 flex items-center justify-center leading-none">
                                                <span class="w-1 h-1 rounded-full bg-indigo-500 mr-2"></span>
                                                {{ $event->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-8 py-12 text-center text-slate-400 font-bold uppercase tracking-widest text-xs italic">Data inisiatif kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
