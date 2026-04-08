<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('events.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Inisiatif <span class="text-indigo-600">Baru</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Luncurkan mobilisasi kegiatan taktis universitas</p>
            </div>
        </div>
    </x-slot>

    <div class="animate-fade-in-up">
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf
            
            @include('events.partials.form')

            <div class="flex items-center justify-end gap-4 pb-20">
                <a href="{{ route('events.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 h-16 px-10">
                    Batalkan Protokol
                </a>
                <button type="submit" class="btn-premium btn-indigo h-16 px-12">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Blueprint
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

