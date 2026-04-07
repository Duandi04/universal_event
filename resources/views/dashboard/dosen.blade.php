<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            Organizer <span class="text-indigo-600">Console</span>
        </h2>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <!-- Dashboard Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card-premium p-8 group relative border-none shadow-indigo-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/30 group-hover:scale-110 transition-transform duration-500 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Total My Events</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $totalMyEvents }}</h3>
                </div>
            </div>

            <div class="card-premium p-8 group relative border-none shadow-emerald-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-emerald-500 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-500 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Active Events</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $activeEvents }}</h3>
                </div>
            </div>

            <div class="card-premium p-8 group relative border-none shadow-violet-900/5">
                <div class="absolute inset-0 bg-gradient-to-br from-violet-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-violet-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-violet-600/30 group-hover:scale-110 transition-transform duration-500 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.25em] mb-1">Total High Participants</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $totalParticipants }}</h3>
                </div>
            </div>
        </div>

        <!-- Quick Access Actions -->
        <div class="flex flex-col lg:flex-row gap-6">
            <a href="{{ route('events.create') }}" class="flex-1 bg-slate-900 text-white rounded-[2.5rem] p-10 shadow-2xl shadow-indigo-900/20 group relative overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-white/5">
                <div class="absolute -right-12 -top-12 w-48 h-48 bg-indigo-600/20 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-black mb-1 tracking-tight">Create New Event</h3>
                        <p class="text-indigo-300 text-xs font-bold uppercase tracking-[0.2em] mb-0">Launch a new experience</p>
                    </div>
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-md border border-white/10 group-hover:bg-indigo-600 group-hover:rotate-12 transition-all duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('events.index') }}" class="flex-1 card-premium p-10 flex items-center justify-between group">
                <div>
                    <h3 class="text-2xl font-black text-slate-800 mb-1 tracking-tight">Manage Tracks</h3>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em] mb-0">Control & monitor your events</p>
                </div>
                <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 group-hover:-rotate-12 transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                </div>
            </a>
        </div>

        <!-- Recent Events Managed By User -->
        <div class="card-premium border-none shadow-indigo-900/5 p-4">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between mb-2">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-black text-xl text-slate-800 tracking-tight">Running Events</h3>
                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-0.5 leading-none">Your currently managed programs</p>
                    </div>
                </div>
            </div>
            
            <div class="p-4 overflow-x-auto">
                @if($myRecentEvents->isEmpty())
                    <div class="p-20 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-center justify-center mx-auto mb-6 opacity-50">
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <p class="text-slate-400 font-bold mb-4 uppercase tracking-[0.2em] text-[0.65rem]">No events under management</p>
                        <a href="{{ route('events.create') }}" class="btn-premium btn-indigo inline-flex h-12 px-6">Launch Your First Event</a>
                    </div>
                @else
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                            <tr>
                                <th class="px-6 py-5">Event Detail</th>
                                <th class="px-6 py-5">Stream</th>
                                <th class="px-6 py-5 text-center">Lifecycle</th>
                                <th class="px-6 py-5 text-center">Manage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($myRecentEvents as $event)
                                <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                    <td class="px-6 py-6">
                                        <div class="flex items-center gap-5">
                                            <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-indigo-400 font-black text-lg group-hover:scale-110 transition-transform duration-500 shadow-xl shadow-slate-900/10">
                                                {{ substr($event->title, 0, 2) }}
                                            </div>
                                            <div class="max-w-[250px] truncate">
                                                <p class="font-black text-slate-800 text-lg group-hover:text-indigo-600 transition-colors leading-tight mb-1">{{ $event->title }}</p>
                                                <div class="flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.2em] leading-none">{{ $event->category }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <p class="font-bold text-slate-700">{{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d M Y') }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Confirmed Room Placeholder</p>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        @if($event->status == 'PUBLISHED')
                                            <span class="px-4 py-1.5 bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-full border border-emerald-100 shadow-sm inline-flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Live
                                            </span>
                                        @elseif($event->status == 'DRAFT')
                                            <span class="px-4 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full border border-slate-200 inline-flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span> Draft
                                            </span>
                                        @else
                                            <span class="px-4 py-1.5 bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100 shadow-sm inline-flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> {{ $event->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-white hover:bg-indigo-600 font-black px-5 py-2.5 rounded-xl border border-indigo-100 hover:border-indigo-600 transition-all text-[10px] uppercase tracking-widest shadow-sm">
                                            Open Toolset
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-8 border-t border-slate-50 text-center">
                    <a href="{{ route('events.index') }}" class="text-[0.65rem] font-black text-slate-400 hover:text-indigo-600 uppercase tracking-[0.3em] transition-all">View Administrative Registry &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
