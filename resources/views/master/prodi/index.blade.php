<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Program <span class="text-indigo-600">Domains</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Specialized academic study programs</p>
            </div>
            <a href="{{ route('prodi.create') }}" class="btn-premium btn-indigo h-14 px-8 shrink-0">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                Deploy Program
            </a>
        </div>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <!-- Main Inventory Card -->
        <div class="card-premium p-2 border-none shadow-indigo-900/5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                        <tr>
                            <th class="px-8 py-6">Study Program</th>
                            <th class="px-8 py-6">Parent Faculty</th>
                            <th class="px-8 py-6 text-center">Identity Code</th>
                            <th class="px-8 py-6 text-right">Toolset</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($prodis as $p)
                            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                                <td class="px-8 py-7">
                                    <div class="flex items-center gap-5">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-900 border border-white/10 flex items-center justify-center text-indigo-400 font-black shadow-xl shadow-slate-900/20 group-hover:scale-105 transition-transform duration-500 shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900 text-base leading-tight group-hover:text-indigo-600 transition-colors mb-0.5">{{ $p->name }}</p>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Academic Program Domain</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-7">
                                    <div class="inline-flex items-center px-4 py-1.5 bg-slate-50 border border-slate-100 rounded-xl text-slate-600 font-bold text-xs group-hover:bg-white transition-colors">
                                        {{ $p->fakultas->name }}
                                    </div>
                                </td>
                                <td class="px-8 py-7 text-center">
                                    <span class="inline-flex px-4 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-xl text-xs font-black shadow-sm group-hover:bg-white transition-colors tracking-widest leading-none">
                                        {{ $p->code }}
                                    </span>
                                </td>
                                <td class="px-8 py-7 text-right">
                                    <div class="inline-flex items-center gap-1.5 p-1.5 bg-slate-50 rounded-2xl border border-slate-100 shadow-inner">
                                        <a href="{{ route('prodi.edit', $p->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Modify Domain">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('prodi.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Execute permanent removal protocol for this program domain?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Terminate Domain">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-32 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="mb-8 w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto border border-slate-100/50 shadow-inner">
                                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <h5 class="text-xl font-black text-slate-800 mb-2">Registry Void</h5>
                                        <p class="text-slate-400 font-bold mb-10 text-sm tracking-tight">No academic program domains have been registered in the system index.</p>
                                        <a href="{{ route('prodi.create') }}" class="btn-premium btn-indigo inline-flex h-12 px-8">Initialize First Domain</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($prodis->hasPages())
                <div class="p-8 border-t border-slate-50">
                    {{ $prodis->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

