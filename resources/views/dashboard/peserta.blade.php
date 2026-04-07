<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            Student <span class="text-indigo-600">Portal</span>
        </h2>
    </x-slot>

    <div class="space-y-12 animate-fade-in-up">
        <!-- Modern Welcome Banner -->
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-violet-600 rounded-[3rem] blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-slate-900 rounded-[2.5rem] p-10 md:p-16 overflow-hidden border border-white/5 shadow-2xl shadow-indigo-900/40">
                <div class="absolute -right-24 -top-24 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none transition-transform duration-1000 group-hover:scale-125"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-violet-600/10 rounded-full blur-3xl pointer-events-none transition-transform duration-1000 group-hover:scale-110"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
                    <div class="text-center md:text-left max-w-xl">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10 text-indigo-300 text-xs font-black uppercase tracking-widest mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Welcome Back, Student
                        </div>
                        <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tighter leading-none">
                            Hello, <span class="text-indigo-400">{{ explode(' ', Auth::user()->name)[0] }}</span>!
                        </h1>
                        <p class="text-slate-400 text-lg md:text-xl font-medium mb-8 leading-relaxed">
                            Discover new skills, earn prestigious certifications, and build a world-class portfolio today.
                        </p>
                        <div class="flex flex-wrap items-center gap-4 justify-center md:justify-start">
                            <a href="{{ route('public.events.index') }}" target="_blank" class="px-8 py-4 bg-white text-slate-900 hover:bg-slate-50 rounded-2xl font-black transition-all duration-300 shadow-xl shadow-white/10 flex items-center gap-3 uppercase tracking-widest text-xs group/btn">
                                <svg class="w-5 h-5 text-indigo-600 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                Browse Global Events
                            </a>
                            <button class="px-8 py-4 bg-transparent text-white border border-white/20 hover:bg-white/10 rounded-2xl font-black transition-all duration-300 uppercase tracking-widest text-xs">
                                View Portfolio
                            </button>
                        </div>
                    </div>
                    
                    <!-- Stats Area inside Banner -->
                    <div class="grid grid-cols-2 gap-6 w-full md:w-auto shrink-0">
                        <div class="bg-white/5 border border-white/10 rounded-[2.5rem] p-8 text-center backdrop-blur-md shadow-inner group/stat hover:bg-white/10 transition-all duration-500">
                            <p class="text-[0.6rem] font-black text-indigo-400 uppercase tracking-[0.3em] mb-2">Registered</p>
                            <p class="text-6xl font-black text-white tracking-tighter group-hover/stat:scale-110 transition-transform duration-500">{{ $registeredEvents }}</p>
                        </div>
                        <div class="bg-indigo-600/20 border border-indigo-400/30 rounded-[2.5rem] p-8 text-center backdrop-blur-md shadow-xl shadow-indigo-600/20 group/stat hover:bg-indigo-600/30 transition-all duration-500">
                            <p class="text-[0.6rem] font-black text-indigo-300 uppercase tracking-[0.3em] mb-2">Earned</p>
                            <p class="text-6xl font-black text-white tracking-tighter group-hover/stat:scale-110 transition-transform duration-500">{{ count($myCertificates) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabbed Interface Section -->
        <div x-data="{ tab: 'upcoming' }" class="space-y-8">
            <!-- Premium Tab Control -->
            <div class="flex items-center gap-1 p-1 bg-slate-200/50 rounded-2xl w-full max-w-sm mx-auto md:mx-0 shadow-inner">
                <button @click="tab = 'upcoming'" 
                        :class="tab === 'upcoming' ? 'bg-white text-indigo-600 shadow-xl shadow-indigo-600/5 translate-y-[-2px]' : 'text-slate-500 hover:text-slate-800'"
                        class="flex-1 py-3.5 text-xs font-black uppercase tracking-widest rounded-xl transition-all duration-500 transform">
                    Active Tracks
                </button>
                <button @click="tab = 'certificates'" 
                        :class="tab === 'certificates' ? 'bg-white text-indigo-600 shadow-xl shadow-indigo-600/5 translate-y-[-2px]' : 'text-slate-500 hover:text-slate-800'"
                        class="flex-1 py-3.5 text-xs font-black uppercase tracking-widest rounded-xl transition-all duration-500 transform">
                    Digital Badges
                </button>
            </div>

            <!-- Content Area for Active Tracks -->
            <div x-show="tab === 'upcoming'" 
                 x-transition:enter="transition ease-out duration-500" 
                 x-transition:enter-start="opacity-0 translate-y-10" 
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="card-premium border-none shadow-indigo-900/5 p-4">
                
                <div class="p-8 pb-4 flex items-center justify-between border-b border-slate-50 mb-6">
                    <div>
                        <h3 class="font-black text-xl text-slate-800 tracking-tight">Active Registrations</h3>
                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-0.5 leading-none">Track your journey across registered events</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto p-4">
                    @if($myRegistrations->isEmpty())
                        <div class="p-20 text-center">
                            <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <p class="text-slate-400 font-bold mb-4">No active tracks found.</p>
                            <a href="{{ route('public.events.index') }}" class="text-indigo-600 font-black text-xs uppercase tracking-widest border-b-2 border-indigo-100 pb-1">Start Discovering &rarr;</a>
                        </div>
                    @else
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                                <tr>
                                    <th class="px-6 py-5">Event Detail</th>
                                    <th class="px-6 py-5">Timeline</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($myRegistrations as $reg)
                                    <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                        <td class="px-6 py-6">
                                            <div class="flex items-center gap-5">
                                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100/50 flex flex-col items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 shadow-sm">
                                                    <span class="text-xs font-black">{{ \Carbon\Carbon::parse($reg->event->detail->start_date)->format('M') }}</span>
                                                    <span class="text-base font-black leading-none">{{ \Carbon\Carbon::parse($reg->event->detail->start_date)->format('d') }}</span>
                                                </div>
                                                <div>
                                                    <p class="font-black text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $reg->event->title }}</p>
                                                    <p class="text-[0.65rem] font-bold text-slate-400 font-mono mt-1">Ticket #{{ $reg->registration_number }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <p class="font-black text-slate-600">{{ \Carbon\Carbon::parse($reg->event->detail->start_date)->translatedFormat('d F Y') }}</p>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Starting at 09:00 AM</p>
                                        </td>
                                        <td class="px-6 py-6 text-center">
                                            @if($reg->status == 'CONFIRMED')
                                                <span class="px-4 py-1.5 bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-full border border-emerald-100 shadow-sm">Terkonfirmasi</span>
                                            @elseif($reg->status == 'PENDING')
                                                <span class="px-4 py-1.5 bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-amber-100 shadow-sm">Menunggu</span>
                                            @else
                                                <span class="px-4 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full border border-slate-200">Dibatalkan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-6 text-center">
                                            @if($reg->status != 'CANCELLED' && $reg->event->status != 'COMPLETED')
                                                <form action="{{ route('registrations.cancel', $reg->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin membatalkan pendaftaran ini?');">
                                                    @csrf
                                                    <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white rounded-xl text-[10px] font-black uppercase tracking-widest border border-rose-100 hover:border-rose-600 transition-all shadow-sm">
                                                        Batal
                                                    </button>
                                                </form>
                                            @else
                                                <span class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center mx-auto text-slate-300">
                                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <!-- Content Area for Digital Badges (Certificates) -->
            <div x-show="tab === 'certificates'" 
                 style="display: none;"
                 x-transition:enter="transition ease-out duration-500" 
                 x-transition:enter-start="opacity-0 translate-y-10" 
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-10">
                
                <div class="flex items-center justify-between px-4">
                    <div>
                        <h3 class="font-black text-2xl text-slate-800 tracking-tight">Verified Certifications</h3>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-[0.25em] mt-1">Showcase your verified achievements to the world</p>
                    </div>
                </div>

                @if(count($myCertificates) == 0)
                    <div class="card-premium border-none shadow-indigo-900/5 p-20 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <p class="text-slate-400 font-bold">No certifications awarded yet.</p>
                        <p class="text-xs font-medium text-slate-400 mt-2">Attend your registered events and check-in to earn certificates.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($myCertificates as $cert)
                            <div class="card-premium group border-none shadow-indigo-900/5 hover:-translate-y-2">
                                <!-- Certificate Graphic Header -->
                                <div class="h-44 bg-slate-900 flex items-center justify-center p-8 relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-violet-700 opacity-80 backdrop-blur-3xl group-hover:opacity-100 transition-opacity duration-500"></div>
                                    <div class="absolute -right-16 -bottom-16 w-48 h-48 bg-white/20 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-1000"></div>
                                    <div class="absolute -left-16 -top-16 w-32 h-32 bg-indigo-400/30 rounded-full blur-2xl"></div>
                                    
                                    <div class="relative z-10 text-center">
                                        <div class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white border border-white/20 mx-auto mb-4 group-hover:rotate-12 transition-transform duration-500">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
                                        </div>
                                        <p class="text-xs font-black text-white/70 uppercase tracking-[0.4em] mb-1 leading-none shadow-sm">Certification</p>
                                        <p class="text-[0.6rem] font-bold text-white/50 uppercase tracking-widest leading-none">University Verified</p>
                                    </div>
                                </div>
                                <div class="p-8">
                                    <div class="mb-6">
                                        <h4 class="font-black text-lg text-slate-800 leading-tight mb-2 group-hover:text-indigo-600 transition-colors">{{ $cert->event->title }}</h4>
                                        <div class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($cert->issued_at)->translatedFormat('d F Y') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-50">
                                        <div>
                                            <p class="text-[0.6rem] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Code</p>
                                            <p class="text-xs font-black text-slate-800 font-mono">{{ explode('/', $cert->certificate_number)[4] ?? 'CERT-IV' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[0.6rem] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Verified By</p>
                                            <p class="text-[0.65rem] font-black text-indigo-500 uppercase tracking-widest leading-none">SI-MEP UVERS</p>
                                        </div>
                                    </div>

                                    @if($cert->file_path)
                                        <a href="{{ Storage::url($cert->file_path) }}" target="_blank" class="w-full h-14 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 font-black flex items-center justify-center gap-3 shadow-xl shadow-indigo-600/20 active:scale-95 transition-all uppercase tracking-widest text-xs">
                                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            View Asset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
