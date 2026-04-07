<x-public-layout>
    <!-- Hero Section -->
    <div class="relative min-h-[60vh] flex items-center overflow-hidden bg-slate-900">
        <!-- Animated Background -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80')] bg-cover bg-center opacity-40 scale-110"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-primary-950 via-primary-900/90 to-transparent"></div>
            <div class="absolute inset-0 backdrop-blur-[2px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20">
            <div class="max-w-3xl animate-fade-in-up">
                <div class="inline-flex items-center space-x-2 bg-primary-500/10 border border-primary-500/20 rounded-full px-4 py-2 mb-8 backdrop-blur-md">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-accent-500"></span>
                    </span>
                    <span class="text-xs font-bold text-primary-200 uppercase tracking-widest">Portal Event Akademik</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-8 leading-[1.1]">
                    Wujudkan <span class="text-gradient-accent">Potensi</span> Lewat Pengalaman Nyata
                </h1>
                
                <p class="text-xl text-slate-300 mb-12 leading-relaxed font-medium max-w-2xl">
                    Temukan berbagai kegiatan seminar, workshop, dan kompetisi yang dirancang khusus untuk meningkatkan kompetensi mahasiswa UVERS.
                </p>
                
                <!-- Search Form -->
                <form action="{{ route('public.events.index') }}" method="GET" class="relative max-w-2xl group">
                    <div class="flex items-center bg-white/10 backdrop-blur-xl rounded-[2rem] border border-white/20 p-2 shadow-2xl hover:bg-white/15 transition-all focus-within:ring-2 focus-within:ring-primary-500/50">
                        <div class="p-3 bg-primary-600 rounded-full shadow-lg ml-1">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari seminar atau workshop..." class="w-full bg-transparent border-0 text-white placeholder-slate-400 focus:ring-0 text-lg px-6 py-3 outline-none font-medium">
                        <button type="submit" class="bg-accent-500 hover:bg-accent-600 text-slate-900 font-bold py-4 px-10 rounded-full transition-all shadow-lg shadow-accent-500/30 hover:scale-105 mr-1">Cari</button>
                    </div>
                </form>

                <!-- Quick Stats -->
                <div class="mt-12 flex space-x-8 text-white/60 text-sm font-bold uppercase tracking-widest">
                    <div class="flex items-center"><span class="text-accent-400 mr-2 text-xl tracking-normal">50+</span> Event Aktif</div>
                    <div class="flex items-center"><span class="text-accent-400 mr-2 text-xl tracking-normal">2k+</span> Peserta</div>
                    <div class="flex items-center"><span class="text-accent-400 mr-2 text-xl tracking-normal">100%</span> Terverifikasi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Filters -->
            <div class="w-full lg:w-72 flex-shrink-0">
                <div class="glass rounded-[2rem] p-8 sticky top-28 shadow-premium">
                    <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200/50">
                        <h3 class="font-extrabold text-slate-900 text-lg">Filter Pencarian</h3>
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    
                    <form action="{{ route('public.events.index') }}" method="GET" class="space-y-8">
                        @if(request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Kategori Event</label>
                            <div class="space-y-2">
                                <a href="{{ route('public.events.index', ['q' => request('q')]) }}" class="group flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold transition-all {{ !request('category') ? 'bg-primary-600 text-white shadow-lg' : 'text-slate-600 hover:bg-white hover:shadow-md' }}">
                                    <span>Semua Kategori</span>
                                    @if(!request('category')) <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> @endif
                                </a>
                                @foreach($categories as $cat)
                                    <a href="{{ route('public.events.index', ['category' => $cat, 'q' => request('q')]) }}" class="group flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request('category') == $cat ? 'bg-primary-600 text-white shadow-lg' : 'text-slate-600 hover:bg-white hover:shadow-md' }}">
                                        <span>{{ $cat }}</span>
                                        @if(request('category') == $cat) <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-4">
                            <a href="{{ route('public.events.index') }}" class="w-full flex items-center justify-center py-4 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 transition-all border border-slate-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Reset Filter
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Event Grid -->
            <div class="flex-1">
                <div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Event Mendatang</h2>
                        <p class="text-slate-500 mt-2 font-medium">Jelajahi dan pilih event akademik untuk meningkatkan kompetensi Anda.</p>
                    </div>
                </div>

                @if($events->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-10">
                        @foreach($events as $event)
                            <a href="{{ route('public.events.show', $event->slug) }}" class="group bg-white rounded-[2.5rem] border border-slate-100 p-3 shadow-premium hover:shadow-2xl transition-all duration-500 flex flex-col h-full transform hover:-translate-y-2 relative overflow-hidden">
                                <!-- Status Badge -->
                                <div class="absolute top-8 left-8 z-20">
                                    <span class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest text-primary-700 shadow-sm border border-white/50">
                                        {{ $event->category }}
                                    </span>
                                </div>
                                
                                <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6">
                                    @if($event->thumbnail)
                                        <img src="{{ Storage::url($event->thumbnail) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-primary-500 to-indigo-600 flex items-center justify-center">
                                            <svg class="w-20 h-20 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Price Badge -->
                                    <div class="absolute bottom-6 right-6">
                                        @if($event->detail && $event->detail->cost == 0)
                                            <span class="bg-emerald-500 text-white px-5 py-2.5 rounded-2xl text-xs font-black shadow-xl shadow-emerald-500/30">GRATIS</span>
                                        @else
                                            <span class="bg-primary-700 text-white px-5 py-2.5 rounded-2xl text-xs font-black shadow-xl shadow-primary-700/30">Rp {{ number_format($event->detail->cost ?? 0, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="px-6 pb-6 flex-1 flex flex-col">
                                    <div class="flex items-center text-[11px] font-bold text-slate-400 mb-4 uppercase tracking-widest">
                                        <svg class="w-4 h-4 mr-2 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d F Y') }} <span class="mx-2 text-slate-200">|</span> {{ \Carbon\Carbon::parse($event->detail->start_date)->format('H:i') }} WIB
                                    </div>
                                    
                                    <h3 class="text-2xl font-extrabold text-slate-900 group-hover:text-primary-600 transition-colors leading-tight mb-4 line-clamp-2">{{ $event->title }}</h3>
                                    
                                    <p class="text-sm font-medium text-slate-500 mb-8 line-clamp-2 leading-relaxed">{{ $event->description }}</p>
                                    
                                    <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between">
                                        <div class="flex items-center text-xs font-bold text-slate-500">
                                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center mr-2 ring-2 ring-white overflow-hidden uppercase">
                                                @if($event->organizer->profile && $event->organizer->profile->avatar)
                                                    <img src="{{ Storage::url($event->organizer->profile->avatar) }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ substr($event->organizer->name, 0, 1) }}
                                                @endif
                                            </div>
                                            <span class="truncate max-w-[120px]">{{ $event->organizer->name }}</span>
                                        </div>
                                        
                                        <div class="flex items-center text-primary-600 font-bold text-sm group-hover:translate-x-1 transition-transform">
                                            Detail
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    
                    <div class="mt-20">
                        {{ $events->links() }}
                    </div>
                @else
                    <div class="text-center py-32 glass rounded-[3rem] border-dashed border-2 border-slate-200">
                        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-8">
                            <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-3">Event Tidak Ditemukan</h3>
                        <p class="text-slate-500 font-medium text-lg">Coba gunakan kata kunci lain atau reset filter pencarian.</p>
                        <a href="{{ route('public.events.index') }}" class="mt-10 inline-flex btn-premium bg-primary-700 text-white">Lihat Semua Event</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-public-layout>
