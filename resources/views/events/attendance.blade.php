<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('events.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Attendance <span class="text-indigo-600">Matrix</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">{{ $event->title }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 animate-fade-in-up">
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card-premium p-6 border-none shadow-indigo-900/5 bg-indigo-600 text-white">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-80 mb-2">Participant Influx</p>
                <div class="flex items-end justify-between">
                    <h3 class="text-3xl font-black">{{ $registrations->whereNotNull('attendance')->count() }} / {{ $registrations->count() }}</h3>
                    <span class="text-[10px] font-black uppercase bg-white/20 px-2 py-1 rounded-lg">Verified Attendance</span>
                </div>
            </div>
        </div>

        <!-- Attendance Data Table Card -->
        <div class="card-premium border-none shadow-indigo-900/5 p-2">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                        <tr>
                            <th class="px-8 py-6">Registry Identity</th>
                            <th class="px-8 py-6">User Vector</th>
                            <th class="px-8 py-6 text-center">Operational Status</th>
                            <th class="px-8 py-6 text-right">Toolset</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($registrations as $reg)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors tracking-tighter font-black text-[10px]">
                                            #{{ substr($reg->registration_number, -4) }}
                                        </div>
                                        <p class="font-black text-slate-500 text-[10px] uppercase tracking-widest">{{ $reg->registration_number }}</p>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <div>
                                        <p class="font-black text-slate-900 text-base leading-tight group-hover:text-indigo-600 transition-colors mb-0.5">{{ $reg->user->name }}</p>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">{{ $reg->user->email }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    @if($reg->attendance)
                                        <div class="inline-flex flex-col items-center">
                                            <span class="inline-flex items-center px-4 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                                Verified
                                            </span>
                                            <p class="text-[8px] font-black text-slate-400 uppercase tracking-tighter mt-1.5">
                                                {{ $reg->attendance->check_in_at->format('H:i, d M Y') }}
                                            </p>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-4 py-1.5 bg-slate-50 text-slate-400 border border-slate-200 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm opacity-60">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-300 mr-2"></span>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-7 text-right">
                                    <div class="inline-flex items-center gap-1.5 p-1.5 bg-slate-50 rounded-2xl border border-slate-100 shadow-inner">
                                        @if(!$reg->attendance)
                                            <form action="{{ route('events.attendance.mark', [$event->id, $reg->user->id]) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="h-9 px-5 flex items-center justify-center bg-white text-emerald-500 hover:text-white hover:bg-emerald-500 rounded-xl transition-all shadow-sm border border-slate-100 font-black text-[9px] uppercase tracking-widest">
                                                    Authorize
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('events.attendance.unmark', [$event->id, $reg->user->id]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="h-9 px-5 flex items-center justify-center bg-white text-rose-400 hover:text-white hover:bg-rose-500 rounded-xl transition-all shadow-sm border border-slate-100 font-black text-[9px] uppercase tracking-widest group/btn" onclick="return confirm('Abort presence verification?')">
                                                    Rollback
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-32 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="mb-8 w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto border border-slate-100/50 shadow-inner">
                                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        </div>
                                        <h5 class="text-xl font-black text-slate-800 mb-2">Registry Empty</h5>
                                        <p class="text-slate-400 font-bold mb-10 text-sm tracking-tight text-center px-10 leading-relaxed">There are currently no confirmed mobilization pannelists for this initiative.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-dashboard-layout>

