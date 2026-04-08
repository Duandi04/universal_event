<x-dashboard-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Portal <span class="text-indigo-600">Mahasiswa</span></h1>
            <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Pemantauan kegiatan, absensi, dan koleksi prestasi digital</p>
        </div>
    </x-slot>

    <div class="space-y-12 animate-fade-in-up">
        <!-- Welcome Banner Segment -->
        <div class="relative overflow-hidden bg-slate-900 rounded-[3rem] p-12 group shadow-2xl shadow-indigo-900/40 border border-white/5">
            <div class="absolute -right-24 -top-24 w-96 h-96 bg-indigo-600/30 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-1000"></div>
            <div class="absolute -left-24 -bottom-24 w-72 h-72 bg-violet-600/20 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-1000"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-10">
                <div class="max-w-2xl text-left">
                    <span class="inline-flex px-4 py-1.5 bg-indigo-500/20 text-indigo-300 text-[10px] font-black uppercase tracking-[0.3em] rounded-full mb-8 border border-indigo-500/30">Status: Mahasiswa Aktif</span>
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tighter leading-none">Selamat Datang Kembali,<br/><span class="text-indigo-400">{{ Auth::user()->name }}</span></h2>
                    <p class="text-slate-400 text-lg font-medium leading-relaxed mb-10 max-w-lg">Sertifikat digital Anda untuk event <span class="text-white font-bold italic">"Universal Career Expo"</span> kini telah tersedia di dashboard prestasi.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('public.events.index') }}" class="btn-premium bg-white text-slate-900 hover:bg-indigo-50 h-16 px-10 border-none">
                            Jelajahi Kegiatan
                        </a>
                        <button class="btn-premium bg-white/10 text-white backdrop-blur-md hover:bg-white/20 h-16 px-10 border border-white/10">
                            Unduh Rangkuman SKPI
                        </button>
                    </div>
                </div>
                <div class="shrink-0">
                    <div class="w-48 h-48 rounded-[3rem] bg-indigo-600 flex items-center justify-center text-white shadow-3xl shadow-indigo-600/50 relative group/icon">
                        <svg class="w-24 h-24 group-hover:scale-110 transition-transform duration-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0012 18.75c-1.03 0-1.9-.4-2.593-.91l-.548-.547z"></path></svg>
                        <div class="absolute -inset-4 bg-indigo-600/20 rounded-[4rem] blur-2xl -z-10 group-hover/icon:scale-150 transition-transform duration-700"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">Event Diikuti</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $registrations->count() }}</h3>
                    <div class="text-emerald-500 flex items-center text-[10px] font-black uppercase tracking-widest leading-none">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                        Aktif
                    </div>
                </div>
            </div>
            
            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">Koleksi Sertifikat</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ $certificates->count() }}</h3>
                    <div class="text-indigo-500 flex items-center text-[10px] font-black uppercase tracking-widest leading-none">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Sah
                    </div>
                </div>
            </div>

            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">Poin SKPI</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">120</h3>
                    <div class="text-slate-300 text-[10px] font-black uppercase tracking-widest leading-none italic">Target: 250</div>
                </div>
            </div>

            <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 leading-none">Kelengkapan Profil</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter leading-none">85<span class="text-lg">%</span></h3>
                    <div class="w-12 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 w-[85%]"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Achievement Registry & Active Tracks -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Digital Badges / Certificates -->
            <div class="lg:col-span-8 space-y-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-2xl font-black text-slate-800 tracking-tight leading-none">Sertifikat Digital</h4>
                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2 leading-none">Registri aset prestasi yang telah terverifikasi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($certificates as $cert)
                        <div class="card-premium group p-8 bg-white border-none shadow-indigo-900/5 hover:shadow-indigo-500/15 transition-all duration-700 relative overflow-hidden h-64 flex flex-col justify-between">
                            <div class="absolute -right-16 -top-16 w-48 h-48 bg-indigo-50 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                            <div class="relative z-10">
                                <div class="flex items-center justify-between mb-6">
                                    <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/20 group-hover:rotate-12 transition-transform duration-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                    </div>
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100 italic">No: #{{ substr($cert->verification_code, 0, 8) }}</span>
                                </div>
                                <h5 class="text-xl font-black text-slate-800 tracking-tight leading-tight group-hover:text-indigo-600 transition-colors mb-2">{{ $cert->event->title }}</h5>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Diterbitkan pada {{ $cert->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="relative z-10 flex items-center justify-between pt-4 border-t border-slate-50">
                                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest flex items-center leading-none">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Terverifikasi
                                </span>
                                <a href="{{ route('public.verification.show', $cert->verification_code) }}" class="text-[9px] font-black text-indigo-500 hover:text-indigo-700 uppercase tracking-widest leading-none">Unduh PDF &rarr;</a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 bg-slate-50/50 rounded-[2.5rem] border-2 border-dashed border-slate-100 flex flex-col items-center justify-center text-center">
                            <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center text-slate-200 mb-6 shadow-sm">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h5 class="text-lg font-black text-slate-800 mb-2">Tidak Ada Sertifikat Digital</h5>
                            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest max-w-xs leading-relaxed">Ikuti kegiatan universitas untuk mulai mengumpulkan prestasi digital Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Active Registration Status -->
            <div class="lg:col-span-4 space-y-8">
                <h4 class="text-2xl font-black text-slate-800 tracking-tight leading-none">Event Terdaftar</h4>
                <div class="space-y-4">
                    @forelse($registrations as $reg)
                        <div class="card-premium p-6 bg-white border-none shadow-indigo-900/5 hover:translate-x-2 transition-all duration-500 flex items-center justify-between group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-indigo-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">{{ $reg->event->category }}</p>
                                    <h5 class="font-black text-slate-800 text-xs leading-none">{{ Str::limit($reg->event->title, 25) }}</h5>
                                </div>
                            </div>
                            <span class="px-3 py-1.5 bg-indigo-50 text-indigo-600 text-[8px] font-black uppercase tracking-widest rounded-lg border border-indigo-100/50 leading-none">Aktif</span>
                        </div>
                    @empty
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest text-center py-10 leading-none">Belum ada pendaftaran aktif</p>
                    @endforelse
                </div>
                
                <!-- Quick Ad -->
                <div class="p-8 bg-indigo-600 rounded-[2.5rem] relative overflow-hidden group shadow-2xl shadow-indigo-600/30 border border-white/5">
                    <div class="absolute -right-12 -bottom-12 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000"></div>
                    <div class="relative z-10 text-white">
                        <h5 class="text-xl font-black mb-2 tracking-tight leading-none">Butuh Bantuan?</h5>
                        <p class="text-indigo-200 text-xs font-bold leading-relaxed mb-6">Akses panduan mahasiswa atau hubungi tim bantuan kemahasiswaan melalui portal pusat bantuan.</p>
                        <a href="#" class="inline-flex h-10 px-6 bg-white text-indigo-600 rounded-xl items-center justify-center text-[10px] font-black uppercase tracking-widest hover:bg-indigo-50 transition-colors shadow-sm">Buka Tiket</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
