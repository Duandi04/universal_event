<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Access <span class="text-indigo-600">Control</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Core user & role registry</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10 animate-fade-in-up">
        <!-- Filters & Search Card -->
        <div class="card-premium p-8 border-none shadow-indigo-900/5">
            <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                <div class="md:col-span-12 lg:col-span-5 group">
                    <label class="label-premium">Strategic Lookup</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="input-premium pl-14" 
                            placeholder="Search by Identity or Vector Email...">
                    </div>
                </div>
                
                <div class="md:col-span-12 lg:col-span-4 group">
                    <label class="label-premium">Permission Domain</label>
                    <select name="role" class="input-premium appearance-none">
                        <option value="">-- All Active Domains --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-12 lg:col-span-3 flex gap-3">
                    <button type="submit" class="btn-premium btn-indigo flex-1 h-14">
                        Search Logs
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-premium bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200 h-14 px-6 shrink-0" title="Reset Filters">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- Users Data Table Card -->
        <div class="card-premium p-2 border-none shadow-indigo-900/5">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-[0.65rem] text-slate-400 uppercase tracking-[0.25em] font-black border-b border-slate-50">
                        <tr>
                            <th class="px-8 py-6">User Identity</th>
                            <th class="px-8 py-6">Role Domain</th>
                            <th class="px-8 py-6">Operational Status</th>
                            <th class="px-8 py-6">Onboarding Date</th>
                            <th class="px-8 py-6 text-right">Toolset</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($users as $user)
                        <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                            <td class="px-8 py-7">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-900 border border-white/10 flex items-center justify-center text-indigo-400 font-black text-xl shadow-xl shadow-slate-900/20 group-hover:scale-105 transition-transform duration-500 shrink-0">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-900 text-base leading-tight group-hover:text-indigo-600 transition-colors mb-0.5">{{ $user->name }}</p>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-7">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($user->roles as $role)
                                        <span class="inline-flex px-3 py-1 bg-indigo-50 text-indigo-600 border border-indigo-100/50 rounded-lg text-[9px] font-black uppercase tracking-widest">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-8 py-7">
                                @if($user->is_active)
                                    <span class="inline-flex items-center px-4 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                        Authorized
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-4 py-1.5 bg-rose-50 text-rose-700 border border-rose-100 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm opacity-60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-2"></span>
                                        Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-7">
                                <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest">{{ $user->created_at->translatedFormat('d F Y') }}</p>
                            </td>
                            <td class="px-8 py-7 text-right">
                                <div class="inline-flex items-center gap-1.5 p-1.5 bg-slate-50 rounded-2xl border border-slate-100 shadow-inner">
                                    <a href="{{ route('users.edit', $user->id) }}" class="w-9 h-9 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all shadow-sm border border-slate-100" title="Modify Access">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    @if($user->id !== Auth::id())
                                    <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-9 h-9 flex items-center justify-center bg-white {{ $user->is_active ? 'text-amber-400 hover:text-amber-600 hover:bg-amber-50' : 'text-emerald-400 hover:text-emerald-600 hover:bg-emerald-50' }} rounded-xl transition-all shadow-sm border border-slate-100" title="{{ $user->is_active ? 'Suspend Access' : 'Authorize Access' }}">
                                            @if($user->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            @endif
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-32 text-center">
                                <div class="max-w-md mx-auto">
                                    <div class="mb-8 w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto border border-slate-100/50 shadow-inner">
                                        <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <h5 class="text-xl font-black text-slate-800 mb-2">No Profiles Found</h5>
                                    <p class="text-slate-400 font-bold mb-10 text-sm tracking-tight">The user registry is currently empty for this specific tactical query.</p>
                                    <a href="{{ route('users.index') }}" class="btn-premium btn-indigo inline-flex h-12 px-8">Refresh Registry</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($users->hasPages())
            <div class="p-8 border-t border-slate-50">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

