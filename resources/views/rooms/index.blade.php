<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Venue <span class="text-indigo-600">Infrastructure</span></h2>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Physical space & capacity management</p>
            </div>
            <a href="{{ route('rooms.create') }}" class="btn-premium btn-indigo h-14 px-8 shrink-0">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                Deploy Room
            </a>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Main Inventory Card -->
        <div class="card-premium p-2 border-none shadow-indigo-900/5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                        <tr>
                            <th class="px-8 py-6">Spatial Identity</th>
                            <th class="px-8 py-6">Geographic Logic</th>
                            <th class="px-8 py-6">Capacity Flow</th>
                            <th class="px-8 py-6">Amenities</th>
                            <th class="px-8 py-6 text-center">Status</th>
                            <th class="px-8 py-6 text-right">Toolset</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($rooms as $room)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-5">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-900 border border-white/10 flex items-center justify-center text-indigo-400 font-black shadow-xl shadow-slate-900/20 group-hover:scale-105 transition-transform duration-500 shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900 text-base leading-tight group-hover:text-indigo-600 transition-colors mb-0.5">{{ $room->name }}</p>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ $room->code }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <p class="font-bold text-slate-700 text-sm mb-0.5">{{ $room->building ?? 'Global Complex' }}</p>
                                    <span class="text-[10px] font-black text-indigo-400/70 uppercase tracking-widest italic leading-none">Tier/Floor {{ $room->floor ?? 'N/A' }}</span>
                                </td>
                                <td class="px-8 py-7">
                                    <div class="inline-flex items-center px-4 py-2 bg-slate-50 border border-slate-100 rounded-xl text-slate-700 text-xs font-black shadow-sm group-hover:bg-white transition-colors">
                                        <svg class="w-3.5 h-3.5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        {{ $room->capacity }} Slots
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <div class="flex flex-wrap gap-2 max-w-[200px]">
                                        @if($room->facilities)
                                            @foreach($room->facilities as $facility)
                                                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase tracking-wider border border-indigo-100/50">{{ $facility }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-[10px] text-slate-300 italic font-bold">Standard Asset</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    @if($room->is_active)
                                        <span class="inline-flex items-center px-4 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                            Operational
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-4 py-1.5 bg-rose-50 text-rose-700 border border-rose-100 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-2"></span>
                                            Locked
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-7 text-right">
                                    <div class="inline-flex items-center gap-1.5 p-1.5 bg-slate-50 rounded-2xl border border-slate-100 shadow-inner">
                                        <a href="{{ route('rooms.edit', $room->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Modify Configuration">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline" onsubmit="return confirm('Execute permanent removal protocol for this venue?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Terminate Asset">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-32 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="mb-8 w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto border border-slate-100/50 shadow-inner overflow-hidden relative group">
                                            <div class="absolute inset-0 bg-indigo-500/0 group-hover:bg-indigo-500/5 transition-colors duration-500"></div>
                                            <svg class="w-10 h-10 text-slate-200 group-hover:text-indigo-200 transition-colors relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <h5 class="text-xl font-black text-slate-800 mb-2">Null Spatial Data</h5>
                                        <p class="text-slate-400 font-bold mb-10 text-sm tracking-tight">System inventory clear. No physical venues registered in deployment logs.</p>
                                        <a href="{{ route('rooms.create') }}" class="btn-premium btn-indigo inline-flex h-12 px-8">Initialize First Venue</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($rooms->hasPages())
                <div class="p-8 border-t border-slate-50">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

