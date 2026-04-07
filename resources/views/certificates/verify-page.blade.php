<x-public-layout>
    <div class="py-24 md:py-32 max-w-5xl mx-auto px-8 animate-fade-in-up">
        <div class="card-premium border-none shadow-2xl shadow-indigo-900/10 overflow-hidden">
            <div class="bg-slate-900 px-10 py-16 md:py-24 text-center relative overflow-hidden">
                <!-- Premium Background Accents -->
                <div class="absolute -right-24 -top-24 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-violet-600/10 rounded-full blur-3xl pointer-events-none"></div>
                
                <div class="relative z-10 w-24 h-24 bg-white/5 border border-white/10 rounded-[2.5rem] mx-auto flex items-center justify-center backdrop-blur-xl mb-8 group hover:scale-110 transition-transform duration-500 shadow-2xl">
                    <svg class="w-12 h-12 text-indigo-400 group-hover:rotate-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-white mb-6 tracking-tighter relative z-10 leading-none">
                    Security <span class="text-indigo-400">Validator</span>
                </h1>
                <p class="text-slate-400 text-lg md:text-xl font-medium max-w-2xl mx-auto relative z-10 leading-relaxed">
                    Verify the authenticity of digital assets and academic credentials issued by <span class="text-indigo-300 font-bold">Universitas Universal</span>.
                </p>
            </div>

            <div class="px-10 py-16 md:px-20 md:py-24 bg-white relative">
                <!-- Session Alerts -->
                @if (session('error'))
                    <div class="mb-12 p-6 bg-rose-50 border border-rose-100 text-rose-800 rounded-3xl flex items-center gap-5 shadow-sm animate-fade-in-up">
                        <div class="w-12 h-12 bg-rose-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-rose-500/20 shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <p class="font-black text-sm uppercase tracking-widest">{{ session('error') }}</p>
                    </div>
                @endif
                
                <form action="{{ route('public.verification.page') }}" method="GET" class="max-w-3xl mx-auto">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-7 flex items-center pointer-events-none transition-transform group-focus-within:scale-110">
                            <svg class="w-7 h-7 text-slate-300 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="code" value="{{ request('code') }}" required
                               class="block w-full pl-20 pr-48 py-7 bg-slate-50 border border-slate-200 rounded-[2.5rem] text-lg font-black text-slate-900 placeholder-slate-300 focus:ring-8 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all shadow-inner group-hover:border-indigo-100"
                               placeholder="E.g. 550e8400-e29b-41d4-a716-446655440000">
                        <div class="absolute inset-y-3 right-3">
                            <button type="submit" class="h-full px-12 bg-indigo-600 hover:bg-slate-900 text-white font-black rounded-3xl shadow-xl shadow-indigo-600/20 transition-all transform active:scale-95 uppercase tracking-[0.2em] text-[10px] flex items-center justify-center gap-3">
                                Start Audit
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </div>
                    <p class="mt-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Global Academic Verification Protocol v2.4</p>
                </form>

                @if($certificate)
                    <div class="mt-24 pt-20 border-t border-slate-100 animate-fade-in-up">
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-[3rem] blur opacity-10 group-hover:opacity-20 transition duration-1000"></div>
                            <div class="relative bg-white border border-emerald-100 rounded-[2.5rem] p-10 md:p-16 shadow-xl shadow-emerald-900/5 text-center">
                                <div class="w-24 h-24 bg-emerald-500 text-white rounded-[2rem] flex items-center justify-center mx-auto mb-10 shadow-2xl shadow-emerald-500/40 relative overflow-hidden">
                                     <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                                     <svg class="w-12 h-12 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                
                                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-4 tracking-tighter">Credential <span class="text-emerald-500 underline decoration-emerald-500/10">Verified</span></h2>
                                <p class="text-slate-400 text-lg font-bold mb-16 uppercase tracking-widest">Official Registration Record Detected</p>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left max-w-4xl mx-auto">
                                    <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-indigo-100 transition-colors group/item">
                                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none">Awarded To</p>
                                        <p class="text-2xl font-black text-slate-900 tracking-tight group-hover/item:text-indigo-600 transition-colors">{{ $certificate->user->name }}</p>
                                    </div>
                                    <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-indigo-100 transition-colors group/item">
                                        <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none">Achievement Track</p>
                                        <p class="text-2xl font-black text-slate-900 tracking-tight group-hover/item:text-indigo-600 transition-colors">{{ $certificate->event->title }}</p>
                                    </div>
                                    <div class="bg-slate-900 rounded-[2rem] p-10 shadow-2xl shadow-slate-900/10 md:col-span-2 flex flex-col md:flex-row justify-between items-start md:items-center relative overflow-hidden">
                                        <div class="absolute -right-12 -top-12 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>
                                        <div class="relative z-10">
                                            <p class="text-[0.65rem] font-black text-indigo-400 uppercase tracking-[0.3em] mb-3 leading-none">System Ledger Code</p>
                                            <p class="text-xl font-black text-white font-mono tracking-wider">{{ $certificate->certificate_number }}</p>
                                        </div>
                                        <div class="mt-8 md:mt-0 text-right relative z-10">
                                             <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-none">Timestamp</p>
                                             <p class="text-xl font-bold text-white tracking-tight">{{ \Carbon\Carbon::parse($certificate->issued_at)->translatedFormat('d F Y') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-16">
                                    <a href="/" class="text-xs font-black text-slate-400 hover:text-indigo-600 uppercase tracking-[0.4em] transition-all border-b border-transparent hover:border-indigo-500 pb-2">Return to Main Stream &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-public-layout>
