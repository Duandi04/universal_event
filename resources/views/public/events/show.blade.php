<x-public-layout>
    <!-- Event Immersive Header -->
    <div class="relative min-h-[50vh] flex items-end bg-slate-900 overflow-hidden">
        <!-- Background Layer -->
        <div class="absolute inset-0 z-0">
            @if($event->thumbnail)
                <img src="{{ Storage::url($event->thumbnail) }}" class="w-full h-full object-cover opacity-40 scale-105 blur-[2px]">
            @else
                <div class="w-full h-full bg-gradient-to-br from-primary-900 via-primary-800 to-indigo-950 opacity-60"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pb-20 animate-fade-in-up">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-12">
                <div class="max-w-4xl">
                    <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full px-5 py-2 mb-8 shadow-xl">
                        <span class="w-2 h-2 rounded-full @if($event->status == 'PUBLISHED') bg-accent-400 @else bg-slate-400 @endif animate-pulse"></span>
                        <span class="text-[10px] font-black text-white tracking-[0.2em] uppercase">{{ $event->category }}</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight leading-[1.1] mb-8 drop-shadow-2xl">
                        {{ $event->title }}
                    </h1>
                    
                    <div class="flex flex-wrap items-center gap-8 text-slate-300 font-bold text-sm">
                        <div class="flex items-center group">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center mr-3 border border-white/10 group-hover:bg-primary-600 transition-colors">
                                <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="tracking-wide">{{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d F Y, H:i') }} WIB</span>
                        </div>
                        <div class="flex items-center group">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center mr-3 border border-white/10 group-hover:bg-primary-600 transition-colors">
                                <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="tracking-wide">{{ $event->detail->location }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-16">
                <!-- About Section -->
                <section class="animate-fade-in-up" style="animation-delay: 0.1s">
                    <div class="flex items-center mb-10">
                        <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 text-primary-700 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Tentang Event Ini</h2>
                    </div>
                    
                    <div class="glass rounded-[2.5rem] p-10 md:p-14 shadow-premium">
                        <article class="prose prose-slate prose-lg max-w-none text-slate-600 font-medium leading-relaxed">
                            {!! nl2br(e($event->description)) !!}
                        </article>

                        <!-- Speakers -->
                        @if($event->detail && $event->detail->speakers)
                            <div class="mt-20 pt-16 border-t border-slate-100">
                                <h3 class="text-xl font-black text-slate-900 mb-10 flex items-center">
                                    <span class="w-2 h-8 bg-accent-500 rounded-full mr-4"></span>
                                    Narasumber & Pembicara
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    @php $speakers = is_string($event->detail->speakers) ? json_decode($event->detail->speakers, true) : $event->detail->speakers; @endphp
                                    @foreach($speakers ?? [] as $speaker)
                                        <div class="group flex items-center p-6 rounded-[2rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl transition-all duration-500">
                                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary-600 to-primary-800 flex items-center justify-center text-white font-black text-2xl mr-6 shadow-lg group-hover:rotate-6 transition-transform">
                                                {{ substr($speaker['name'] ?? '?', 0, 1) }}
                                            </div>
                                            <div>
                                                <h4 class="font-black text-slate-900 text-lg mb-1 leading-tight">{{ $speaker['name'] ?? 'TBA' }}</h4>
                                                <p class="text-primary-600 text-[11px] font-black uppercase tracking-widest">{{ $speaker['title'] ?? 'Speaker' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                <!-- Eligibility Area -->
                @if($event->targets->count() > 0)
                <section class="animate-fade-in-up" style="animation-delay: 0.2s">
                    <div class="bg-gradient-to-br from-slate-900 to-primary-950 rounded-[2.5rem] p-10 md:p-14 flex flex-col md:flex-row items-center relative overflow-hidden group shadow-glass">
                        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-primary-600/10 rounded-full blur-[80px] group-hover:bg-primary-600/20 transition-all duration-700"></div>
                        
                        <div class="w-20 h-20 rounded-3xl bg-white/10 flex items-center justify-center text-accent-400 mb-8 md:mb-0 md:mr-10 flex-shrink-0 border border-white/10 shadow-inner">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div class="relative z-10 text-center md:text-left">
                            <h4 class="text-2xl font-black text-white mb-3">Persyaratan Peserta</h4>
                            <p class="text-primary-100 text-lg font-medium leading-relaxed opacity-80">
                                Event ini terbuka secara eksklusif untuk Mahasiswa dari 
                                <span class="text-accent-400 font-black decoration-accent-400/30 underline decoration-2 underline-offset-4">
                                    {{ $event->targets->map(function($t){ 
                                        return $t->targetable_type == \App\Models\ProgramStudi::class ? 'Prodi ' . (\App\Models\ProgramStudi::find($t->targetable_id)->name ?? '') : 'Fakultas ' . (\App\Models\Fakultas::find($t->targetable_id)->name ?? ''); 
                                    })->join(', ') }}
                                </span>
                            </p>
                        </div>
                    </div>
                </section>
                @endif
            </div>

            <!-- Sidebar / CTA Area -->
            <div class="lg:col-span-1">
                <div class="space-y-8 sticky top-28">
                    <!-- Dynamic CTA Card -->
                    <div class="bg-white rounded-[2.5rem] p-10 shadow-premium border border-slate-100">
                        <div class="mb-10 text-center lg:text-left">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-4">Investasi Ilmu</span>
                            <div class="text-5xl font-black text-slate-900 tracking-tighter">
                                @if($event->detail && $event->detail->cost == 0)
                                    <span class="text-emerald-600 drop-shadow-sm">GRATIS</span>
                                @else
                                    <span class="text-slate-900 leading-none tracking-tight">Rp {{ number_format($event->detail->cost ?? 0, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="space-y-4">
                            @auth
                                @if($event->status == 'PUBLISHED')
                                    <form action="{{ route('registrations.register', $event->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full btn-premium bg-indigo-600 text-white text-lg py-6 shadow-xl shadow-indigo-600/30 hover:bg-indigo-700">
                                            Daftar Sekarang
                                            <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full py-6 rounded-[2rem] bg-slate-50 text-slate-400 font-black uppercase tracking-widest cursor-not-allowed border-2 border-dashed border-slate-200">
                                        Pendaftaran Ditutup
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="w-full btn-premium bg-slate-900 text-white text-lg py-6 shadow-2xl">
                                    Masuk untuk Daftar
                                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                </a>
                            @endauth
                        </div>

                        <!-- Quick Info Grid -->
                        <div class="mt-14 space-y-8 pt-10 border-t border-slate-100">
                            <div class="flex items-center group">
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mr-5 flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">Batas Pendaftaran</h5>
                                    <p class="text-sm font-black text-slate-900">{{ \Carbon\Carbon::parse($event->detail->registration_deadline)->translatedFormat('d F Y') }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center group">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mr-5 flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">Kapasitas Peserta</h5>
                                    <p class="text-sm font-black text-slate-900">{{ $event->detail->quota }} Orang</p>
                                </div>
                            </div>

                            <div class="flex items-center group">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mr-5 flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">Penyelenggara</h5>
                                    <p class="text-sm font-black text-slate-900 truncate max-w-[150px]">{{ $event->organizer->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Component -->
                    <div class="bg-slate-50 rounded-[2.5rem] p-8 border border-slate-100 flex flex-col items-center text-center">
                        <h5 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6">Sebarkan Informasi</h5>
                        <div class="flex gap-3">
                            <button class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-900 hover:text-white transition-all transform hover:scale-110"><i class="fab fa-facebook-f"></i></button>
                            <button class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-900 hover:text-white transition-all transform hover:scale-110"><i class="fab fa-twitter"></i></button>
                            <button class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-900 hover:text-white transition-all transform hover:scale-110"><i class="fab fa-whatsapp text-lg text-emerald-500 hover:text-white"></i></button>
                            <button class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-500 hover:bg-slate-900 hover:text-white transition-all transform hover:scale-110"><i class="far fa-copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
