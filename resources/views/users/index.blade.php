<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Manajemen <span class="text-blue-600">Pengguna</span></h1>
        </div>
    </x-slot>

    <!-- Filters & Search -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 mb-8">
        <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-12 pr-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition" 
                    placeholder="Cari Nama atau Email...">
                <svg class="w-6 h-6 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <select name="role" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition appearance-none">
                <option value="">-- Semua Role --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 text-xs uppercase tracking-widest">
                    Cari Data
                </button>
                <a href="{{ route('users.index') }}" class="px-6 py-4 bg-gray-100 text-gray-500 font-extrabold rounded-2xl hover:bg-gray-200 transition text-xs uppercase tracking-widest flex items-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-8 py-6 text-xs font-extrabold text-gray-400 uppercase tracking-[0.2em]">Pengguna</th>
                        <th class="px-8 py-6 text-xs font-extrabold text-gray-400 uppercase tracking-[0.2em]">Role</th>
                        <th class="px-8 py-6 text-xs font-extrabold text-gray-400 uppercase tracking-[0.2em]">Status</th>
                        <th class="px-8 py-6 text-xs font-extrabold text-gray-400 uppercase tracking-[0.2em]">Terdaftar</th>
                        <th class="px-8 py-6 text-xs font-extrabold text-gray-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition duration-300 group">
                        <td class="px-8 py-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mr-4 group-hover:rotate-6 transition-transform shadow-sm font-black text-xl">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="block font-extrabold text-gray-900">{{ $user->name }}</span>
                                    <span class="block text-xs font-bold text-gray-400 mt-1 uppercase tracking-tight">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @foreach($user->roles as $role)
                                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-extrabold uppercase tracking-widest">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-8 py-6">
                            @if($user->is_active)
                                <span class="inline-flex items-center text-green-600 text-xs font-extrabold uppercase tracking-widest">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center text-red-600 text-xs font-extrabold uppercase tracking-widest opacity-60">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                    Non-aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-sm font-bold text-gray-500">
                            {{ $user->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="p-2.5 bg-gray-50 text-gray-400 hover:bg-blue-600 hover:text-white rounded-xl transition duration-300 shadow-sm border border-gray-100 hover:border-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @if($user->id !== Auth::id())
                                <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2.5 {{ $user->is_active ? 'bg-orange-50 text-orange-400 hover:bg-orange-600' : 'bg-green-50 text-green-400 hover:bg-green-600' }} hover:text-white rounded-xl transition duration-300 shadow-sm border border-gray-100" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($user->is_active)
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @endif
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-gray-500 font-bold">
                            Tidak ada pengguna ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</x-dashboard-layout>
