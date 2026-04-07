<x-public-layout>
    <div class="py-12 md:py-24 max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-900/5 overflow-hidden border border-slate-100">
            <div class="bg-blue-600 px-8 py-10 md:py-16 text-center relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <polygon points="0,100 100,0 100,100"></polygon>
                    </svg>
                </div>
                
                <div class="relative z-10 w-24 h-24 bg-white/20 rounded-3xl mx-auto flex items-center justify-center backdrop-blur-sm mb-6 border border-white/30">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white mb-4 tracking-tight drop-shadow-md relative z-10">
                    Verifikasi Sertifikat
                </h1>
                <p class="text-blue-100 text-lg max-w-2xl mx-auto relative z-10">
                    Masukkan UUID atau Kode Unik sertifikat pada form di bawah ini untuk memverifikasi keaslian dokumen yang diterbitkan oleh Universitas Universal.
                </p>
            </div>

            <div class="px-8 py-10 md:px-12 md:py-16">
                <!-- Session Alerts -->
                @if (session('error'))
                    <div class="mb-8 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <p class="font-bold text-sm">{{ session('error') }}</p>
                    </div>
                @endif
                
                <form action="{{ route('public.verification.page') }}" method="GET" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="code" value="{{ request('code') }}" required
                               class="block w-full pl-14 pr-32 py-5 bg-slate-50 border border-slate-200 rounded-full text-lg font-bold text-slate-800 placeholder-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-inner"
                               placeholder="Contoh: 550e8400-e29b-41d4-a716-446655440000">
                        <div class="absolute inset-y-2 right-2">
                            <button type="submit" class="h-full px-8 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-full shadow-lg shadow-blue-600/30 transition-all transform active:scale-95 uppercase tracking-widest text-sm flex items-center justify-center gap-2">
                                Cek Keaslian
                            </button>
                        </div>
                    </div>
                </form>

                @if($certificate)
                    <div class="mt-16 pt-10 border-t-2 border-dashed border-slate-200">
                        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 rounded-[2rem] p-8 md:p-12 shadow-sm text-center">
                            <div class="w-20 h-20 bg-emerald-500 text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-500/30">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            
                            <h2 class="text-3xl font-black text-emerald-800 mb-2 tracking-tight">Sertifikat Valid!</h2>
                            <p class="text-emerald-600 font-medium mb-8">Dokumen ini diterbitkan secara sah dan terekam di sistem Universitas Universal.</p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                                <div class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100/50">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Diberikan Kepada</p>
                                    <p class="text-lg font-black text-slate-800">{{ $certificate->user->name }}</p>
                                </div>
                                <div class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100/50">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Kegiatan</p>
                                    <p class="text-lg font-bold text-slate-800">{{ $certificate->event->title }}</p>
                                </div>
                                <div class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100/50 md:col-span-2 flex flex-col md:flex-row justify-between items-start md:items-center">
                                    <div>
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nomor Sertifikat</p>
                                        <p class="text-sm font-bold text-slate-800 font-mono">{{ $certificate->certificate_number }}</p>
                                    </div>
                                    <div class="mt-4 md:mt-0 text-right">
                                         <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Diterbitkan Pada</p>
                                         <p class="text-sm font-bold text-slate-800">{{ \Carbon\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-public-layout>
