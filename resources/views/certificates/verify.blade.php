<x-public-layout>
    <div class="py-12 md:py-24 max-w-5xl mx-auto px-6">
        
        <div class="mb-10 text-center">
            <a href="{{ route('public.verification.page') }}" class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition bg-white px-4 py-2 rounded-full shadow-sm border border-blue-100">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Pencarian
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            <div class="grid grid-cols-1 md:grid-cols-5 h-full">
                <!-- Status Sidebar -->
                <div class="md:col-span-2 bg-gradient-to-b from-blue-700 to-blue-900 p-10 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(white 1px, transparent 1px); background-size: 20px 20px;"></div>
                    
                    <div class="w-28 h-28 bg-emerald-400 rounded-full flex items-center justify-center shadow-lg shadow-emerald-500/40 mb-6 relative z-10 border-4 border-emerald-300">
                        <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    
                    <h2 class="text-3xl font-black text-white tracking-tight mb-2 relative z-10">Terverifikasi!</h2>
                    <p class="text-blue-200 font-medium relative z-10">Sertifikat ini sah dan terdaftar pada database sistem universitas.</p>
                </div>
                
                <!-- Details -->
                <div class="md:col-span-3 p-10 md:p-14 bg-white flex flex-col justify-center">
                    <h3 class="text-xs font-extrabold text-blue-600 uppercase tracking-[0.2em] mb-8 pb-4 border-b border-slate-100 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Detail Dokumen
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Diberikan Kepada</p>
                            <p class="text-xl font-black text-slate-800">{{ $certificate->user->name }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nama Kegiatan</p>
                            <p class="text-lg font-bold text-slate-700 leading-snug">{{ $certificate->event->title }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-6 pt-6 border-t border-slate-50 border-dashed">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nomor Sertifikat</p>
                                <p class="text-sm font-bold text-slate-900 font-mono bg-slate-50 inline-block px-3 py-1.5 rounded-lg border border-slate-100">{{ $certificate->certificate_number }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tanggal Terbit</p>
                                <p class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ \Carbon\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
