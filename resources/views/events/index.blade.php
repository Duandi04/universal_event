<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Registri <span class="text-indigo-600">Administrasi Kegiatan</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Pusat kontrol inisiatif dan mobilisasi kegiatan universitas</p>
            </div>
            <div class="shrink-0 flex items-center gap-3">
                <a href="{{ route('events.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 h-14 px-6 shrink-0" title="Atur Ulang Filter">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </a>
                <a href="{{ route('events.create') }}" class="btn-premium btn-indigo h-14 px-8 text-xs shadow-xl shadow-indigo-500/20">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Buat Kegiatan Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 animate-fade-in-up">
        <!-- Status Filtration -->
        <div class="flex flex-wrap items-center gap-2 p-1.5 bg-slate-100 rounded-2xl shadow-inner w-full md:w-max overflow-x-auto custom-scrollbar border border-slate-200/50">
            <a href="{{ route('events.index') }}" 
               class="px-5 py-2.5 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all duration-300 {{ !request('status') ? 'bg-white text-indigo-600 shadow-lg shadow-indigo-600/5 translate-y-[-1px]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                Semua Jalur
            </a>
            @php
                $statusMap = [
                    'DRAFT' => 'DRAF',
                    'SUBMITTED' => 'DIAJUKAN',
                    'APPROVED' => 'DISETUJUI',
                    'PUBLISHED' => 'TERBIT',
                    'REJECTED' => 'DITOLAK',
                    'COMPLETED' => 'SELESAI'
                ];
            @endphp
            @foreach($statusMap as $key => $label)
                <a href="{{ route('events.index', ['status' => $key]) }}" 
                   class="px-5 py-2.5 text-[10px] font-black uppercase tracking-widest rounded-xl transition-all duration-300 {{ request('status') == $key ? 'bg-white text-indigo-600 shadow-lg shadow-indigo-600/5 translate-y-[-1px]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Events Data Table Card -->
        <div class="card-premium border-none shadow-indigo-900/5 p-2 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                        <tr>
                            <th class="px-8 py-6">Detail Inisiatif</th>
                            <th class="px-8 py-6">Jadwal & Lokasi</th>
                            <th class="px-8 py-6">Aliran Kapasitas</th>
                            <th class="px-8 py-6 text-center">Siklus Hidup</th>
                            <th class="px-8 py-6 text-right">Alat Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($events as $event)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-6">
                                        <div class="w-16 h-16 rounded-[1.25rem] bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-200 font-black overflow-hidden shadow-inner group-hover:scale-105 transition-all duration-500 shrink-0">
                                            @if($event->thumbnail)
                                                <img src="{{ Storage::url($event->thumbnail) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xl text-indigo-200 opacity-50">{{ substr($event->title, 0, 2) }}</span>
                                            @endif
                                        </div>
                                        <div class="max-w-md">
                                            <p class="font-black text-slate-900 text-lg leading-tight group-hover:text-indigo-600 transition-colors mb-1">{{ $event->title }}</p>
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex px-2.5 py-0.5 bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-[0.1em] rounded border border-indigo-100/50 shadow-sm">{{ $event->category }}</span>
                                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Grup {{ $event->level }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <p class="font-black text-slate-700 text-sm mb-1">{{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d F Y') }}</p>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span class="text-[11px] font-bold text-slate-400 truncate max-w-[150px]">{{ $event->detail->location }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    @php 
                                        $regCount = $event->registrations_count ?? $event->registrations->count();
                                        $quota = $event->detail->quota ?: 1;
                                        $percent = min(100, ($regCount / $quota) * 100);
                                    @endphp
                                    <div class="w-40">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $regCount }} / {{ $quota }} Slot</span>
                                            <span class="text-[10px] font-bold text-indigo-600">{{ round($percent) }}%</span>
                                        </div>
                                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden border border-slate-50 shadow-inner">
                                            <div class="h-full bg-indigo-500 rounded-full shadow-lg shadow-indigo-500/20 transition-all duration-1000 group-hover:bg-indigo-600" style="width: {{ $percent }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    <span class="inline-flex items-center px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border transition-all duration-500 shadow-sm
                                        @if($event->status == 'PUBLISHED') bg-emerald-50 text-emerald-700 border-emerald-100 
                                        @elseif($event->status == 'SUBMITTED') bg-amber-50 text-amber-700 border-amber-100
                                        @elseif($event->status == 'DRAFT') bg-slate-50 text-slate-500 border-slate-200 
                                        @elseif($event->status == 'REJECTED') bg-rose-50 text-rose-700 border-rose-100 
                                        @elseif($event->status == 'APPROVED') bg-sky-50 text-sky-700 border-sky-100
                                        @else bg-slate-800 text-white border-slate-700 @endif">
                                        <span class="w-1.5 h-1.5 rounded-full mr-2.5 animate-pulse
                                            @if($event->status == 'PUBLISHED') bg-emerald-500 
                                            @elseif($event->status == 'SUBMITTED') bg-amber-500
                                            @elseif($event->status == 'DRAFT') bg-slate-400 
                                            @elseif($event->status == 'REJECTED') bg-rose-500 
                                            @elseif($event->status == 'APPROVED') bg-sky-500
                                            @else bg-white @endif"></span>
                                        {{ $statusMap[$event->status] ?? $event->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-7 text-right">
                                    <div class="inline-flex items-center gap-1.5 p-1.5 bg-slate-50 rounded-2xl border border-slate-100 shadow-inner group/tools">
                                        @can('update', $event)
                                            <a href="{{ route('events.edit', $event->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Ubah Cepat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                        @endcan

                                        @if(in_array($event->status, ['DRAFT', 'REJECTED']) && Auth::id() === $event->organizer_id)
                                            <form action="{{ route('events.approval.submit', $event->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Ajukan Tinjauan" onclick="return confirm('Luncurkan urutan peninjauan untuk inisiatif ini?')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                                </button>
                                            </form>
                                        @endif

                                        @can('approve', $event)
                                            <a href="{{ route('events.approval.show', $event->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Konsol Persetujuan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                            </a>
                                        @endcan

                                        @if(in_array($event->status, ['PUBLISHED', 'APPROVED', 'COMPLETED']))
                                            <a href="{{ route('events.attendance.index', $event->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Matriks Kehadiran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </a>
                                            <a href="{{ route('certificates.design', $event->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Desain Sertifikat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0012 3c1.268 0 2.39.63 3.068 1.593m-2.14 19.04a2 2 0 01-3.498 0L6.62 19.052c-.67-.342-1.09-1.067-1.09-1.842V7.111c0-.888.591-1.66 1.446-1.891l.857-.231A2 2 0 0110.871 3.75l2.258 2.258A2 2 0 0114.129 9.07l-.857.231c-.855.23-1.446 1.003-1.446 1.891V17.21c0 .775-.42 1.5-1.09 1.842l-.528.269z"></path></svg>
                                            </a>
                                        @endif

                                        @can('delete', $event)
                                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Hapus Inisiatif" onclick="return confirm('Hapus inisiatif ini secara permanen dari log?')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-32 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="mb-8 w-28 h-28 bg-slate-50 rounded-[3rem] flex items-center justify-center mx-auto border border-slate-100/50 shadow-inner">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <h5 class="text-xl font-black text-slate-800 mb-2">Tidak Ada Kegiatan Ditemukan</h5>
                                        <p class="text-slate-400 font-medium mb-10">Saat ini tidak ada kegiatan yang terdaftar dalam log administratif untuk kriteria ini.</p>
                                        <a href="{{ route('events.create') }}" class="btn-premium btn-indigo inline-flex h-12 px-8 text-[10px]">Buat Inisiatif Pertama</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($events->hasPages())
                <div class="p-8 border-t border-slate-50">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
