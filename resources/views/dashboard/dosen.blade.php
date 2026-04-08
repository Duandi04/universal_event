<x-dashboard-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Dasbor <span class="text-indigo-600">Penyelenggara</span></h1>
            <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Pusat kendali operasional dan manajemen kegiatan universitas</p>
        </div>
    </x-slot>

    <div class="space-y-12 animate-fade-in-up">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-premium p-8 group border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-indigo-600 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-indigo-600/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Total Kegiatan</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalEvents }}</h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-emerald-900/5 hover:shadow-emerald-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-emerald-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-emerald-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Grup Target</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalTargets }}</h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-amber-900/5 hover:shadow-amber-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-amber-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-amber-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Penerbitan Sertifikat</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalCertificates }}</h3>
            </div>

            <div class="card-premium p-8 group border-none shadow-rose-900/5 hover:shadow-rose-500/10 transition-all duration-500">
                <div class="w-14 h-14 bg-rose-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-rose-500/30 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500 mb-8">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">Indeks Partisipasi</p>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">82<span class="text-lg">%</span></h3>
            </div>
        </div>

        <!-- Operational Hub -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <a href="{{ route('events.create') }}" class="group relative bg-slate-900 text-white rounded-[2.5rem] p-12 transition-all duration-700 hover:-translate-y-3 shadow-2xl shadow-indigo-900/40 border border-white/5 overflow-hidden">
                <div class="absolute -right-24 -top-24 w-72 h-72 bg-indigo-600/30 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-1000"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-black mb-2 tracking-tight leading-none text-white">Buat Event Baru</h3>
                        <p class="text-indigo-400 text-[10px] font-black uppercase tracking-[0.3em] mb-0 leading-none">Rancang kegiatan taktis baru dan mobilisasi peserta</p>
                    </div>
                    <div class="w-20 h-20 bg-white/5 rounded-[2rem] flex items-center justify-center backdrop-blur-3xl border border-white/10 group-hover:bg-indigo-600 group-hover:rotate-12 group-hover:scale-110 shadow-xl transition-all duration-700">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('events.index') }}" class="card-premium p-12 flex items-center justify-between group h-full bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-700">
                <div>
                    <h3 class="text-3xl font-black text-slate-800 mb-2 tracking-tight leading-none group-hover:text-indigo-600 transition-colors">Kelola Kegiatan</h3>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-0 leading-none">Monitoring status kegiatan dan akses data peserta</p>
                </div>
                <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2rem] flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 group-hover:-rotate-12 group-hover:scale-110 shadow-sm transition-all duration-700">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01m-.01 4h.01"></path></svg>
                </div>
            </a>
        </div>

        <!-- Quick Access Console -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:scale-[1.02] transition-all duration-500 overflow-hidden relative group">
                <div class="absolute inset-0 bg-indigo-50/50 translate-y-full group-hover:translate-y-0 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        </div>
                        <h4 class="font-black text-slate-800 tracking-tight leading-none group-hover:text-indigo-600 transition-colors">Konsol Absensi</h4>
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Validasi kehadiran secara real-time</p>
                </div>
            </div>

            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:scale-[1.02] transition-all duration-500 overflow-hidden relative group">
                <div class="absolute inset-0 bg-emerald-50/50 translate-y-full group-hover:translate-y-0 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0012 3c1.268 0 2.39.63 3.068 1.593m-2.14 19.04a2 2 0 01-3.498 0L6.62 19.052c-.67-.342-1.09-1.067-1.09-1.842V7.111c0-.888.591-1.66 1.446-1.891l.857-.231A2 2 0 0110.871 3.75l2.258 2.258A2 2 0 0114.129 9.07l-.857.231c-.855.23-1.446 1.003-1.446 1.891V17.21c0 .775-.42 1.5-1.09 1.842l-.528.269z"></path></svg>
                        </div>
                        <h4 class="font-black text-slate-800 tracking-tight leading-none group-hover:text-emerald-600 transition-colors">Desain Sertifikat</h4>
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Rancang aset digital untuk peserta</p>
                </div>
            </div>

            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:scale-[1.02] transition-all duration-500 overflow-hidden relative group">
                <div class="absolute inset-0 bg-amber-50/50 translate-y-full group-hover:translate-y-0 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-all duration-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="font-black text-slate-800 tracking-tight leading-none group-hover:text-amber-600 transition-colors">Data Pendapatan</h4>
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Analisis arus kas dari biaya pendaftaran</p>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
