<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('events.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Ubah <span class="text-indigo-600">Spesifikasi</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Sesuaikan parameter inisiatif taktis universitas yang ada</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <div class="p-6 bg-indigo-50/50 border border-indigo-100 rounded-[2rem] flex items-center shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mr-5 shadow-xl shadow-indigo-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status Siklus Hidup Operasional</p>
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
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-4 py-1.5 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-indigo-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-white mr-2 animate-pulse"></span>
                        {{ $statusMap[$event->status] ?? $event->status }}
                    </span>
                </div>
            </div>
        </div>

        <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf
            @method('PUT')
            
            @include('events.partials.form')

            <div class="flex items-center justify-end gap-4 pb-20">
                <a href="{{ route('events.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 h-16 px-10">
                    Batalkan Protokol
                </a>
                <button type="submit" class="btn-premium btn-indigo h-16 px-12">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 4v5h.586m10.366 2.134a9 9 0 11-1.414-7l-1.414 1.414M11 2v4h4"></path></svg>
                    Sinkronkan Spesifikasi
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>
