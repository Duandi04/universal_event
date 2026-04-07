<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-slate-500 font-medium mt-1">Selamat datang kembali, <span class="text-primary-600 font-bold">{{ Auth::user()->name }}</span>!</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/events" class="btn-premium bg-white text-slate-700 border border-slate-200 text-sm py-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari Event
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="glass rounded-[2rem] p-8 shadow-premium border-white/40">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center text-primary-700 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="text-3xl font-black text-slate-900 mb-1 tracking-tight">12</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Event Terdaftar</div>
            </div>

            <div class="glass rounded-[2rem] p-8 shadow-premium border-white/40">
                <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="text-3xl font-black text-slate-900 mb-1 tracking-tight">8</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sertifikat Terbit</div>
            </div>

            <div class="glass rounded-[2rem] p-8 shadow-premium border-white/40">
                <div class="w-12 h-12 bg-accent-100 rounded-2xl flex items-center justify-center text-accent-700 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="text-3xl font-black text-slate-900 mb-1 tracking-tight">2</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Event Mendatang</div>
            </div>

            <div class="glass rounded-[2rem] p-8 shadow-premium border-white/40">
                <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white mb-6 shadow-lg shadow-slate-900/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="text-3xl font-black text-slate-900 mb-1 tracking-tight">45</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Poin Aktivitas</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Recent Activity -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Event Terbaru Anda</h3>
                    <a href="/my-events" class="text-sm font-bold text-primary-600 hover:underline transition-all underline-offset-4 decoration-2 decoration-primary-600/30">Lihat Semua</a>
                </div>
                
                <div class="space-y-6">
                    <!-- Placeholder Rows -->
                    <div class="group bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500 flex items-center gap-6 transform hover:-translate-x-1">
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex-shrink-0 group-hover:scale-105 transition-transform"></div>
                        <div class="flex-1">
                            <h4 class="font-black text-slate-900 text-lg mb-1 leading-tight group-hover:text-primary-600 transition-colors line-clamp-1">Seminar Kewirausahaan Digital 2026</h4>
                            <div class="flex items-center text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <span class="text-emerald-600 mr-3">Terkonfirmasi</span>
                                <span>&bull; 24 April 2026</span>
                            </div>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>

                    <div class="group bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500 flex items-center gap-6 transform hover:-translate-x-1">
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex-shrink-0 group-hover:scale-105 transition-transform"></div>
                        <div class="flex-1">
                            <h4 class="font-black text-slate-900 text-lg mb-1 leading-tight group-hover:text-primary-600 transition-colors line-clamp-1">Workshop UI/UX Design Intermediate</h4>
                            <div class="flex items-center text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <span class="text-accent-500 mr-3">Menunggu Pembayaran</span>
                                <span>&bull; 15 Mei 2026</span>
                            </div>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions / Sidebar -->
            <div class="space-y-10">
                <div class="glass rounded-[2rem] p-10 shadow-premium border-white/40">
                    <h3 class="font-black text-slate-900 text-xl mb-8 tracking-tight">Tautan Cepat</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <button class="w-full flex items-center p-4 rounded-[1.5rem] bg-white border border-slate-100 font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-700 hover:border-primary-100 transition-all shadow-sm group">
                            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center text-primary-600 mr-4 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            Update Profil
                        </button>
                        <button class="w-full flex items-center p-4 rounded-[1.5rem] bg-white border border-slate-100 font-bold text-slate-700 hover:bg-accent-50 hover:text-accent-700 hover:border-accent-100 transition-all shadow-sm group">
                            <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center text-accent-600 mr-4 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            Unduh Sertifikat
                        </button>
                    </div>
                </div>

                <!-- Announcement / Info -->
                <div class="bg-gradient-to-br from-primary-700 to-indigo-900 rounded-[2.5rem] p-10 text-white shadow-glass relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-[40px] group-hover:scale-150 transition-all duration-1000"></div>
                    <div class="relative z-10">
                        <h4 class="font-black text-xl mb-4 leading-tight">Butuh Bantuan?</h4>
                        <p class="text-primary-100 text-sm font-medium leading-relaxed opacity-80 mb-8">Pelajari cara pendaftaran event dan manajemen profil Anda di panduan bantuan.</p>
                        <button class="bg-white text-primary-700 px-6 py-3 rounded-2xl font-black text-sm shadow-xl hover:bg-primary-50 transition-colors">Buka Panduan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
