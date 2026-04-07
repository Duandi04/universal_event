<x-dashboard-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Laporan & <span class="text-blue-600">Analytics</span></h1>
    </x-slot>

    <!-- Global Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10 flex items-center">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mr-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <h3 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-1">Total Event</h3>
                    <p class="text-3xl font-extrabold text-gray-900">{{ $totalEvents }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 bg-green-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10 flex items-center">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mr-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-1">Partisipan Aktif</h3>
                    <p class="text-3xl font-extrabold text-gray-900">{{ $totalParticipants }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 bg-orange-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10 flex items-center">
                <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center mr-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <h3 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-1">Rata-rata Partisipasi</h3>
                    <p class="text-3xl font-extrabold text-gray-900">{{ $avgParticipation }} <span class="text-xs text-gray-400 font-bold ml-1">/ event</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Filter Header -->
        <div class="p-8 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-6">
             <form id="filterForm" method="GET" class="flex flex-wrap gap-4">
                <select name="category" class="rounded-xl border-gray-100 bg-gray-50 text-xs font-bold py-3 px-4 focus:ring-blue-500 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="date" name="start_date" class="rounded-xl border-gray-100 bg-gray-50 text-xs font-bold py-3 px-4 focus:ring-blue-500 transition-all" value="{{ request('start_date') }}">
                <input type="date" name="end_date" class="rounded-xl border-gray-100 bg-gray-50 text-xs font-bold py-3 px-4 focus:ring-blue-500 transition-all" value="{{ request('end_date') }}">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-extrabold rounded-xl text-xs hover:bg-blue-700 transition transform active:scale-95">Filter</button>
                <a href="{{ route('reports.index') }}" class="px-6 py-3 bg-gray-50 text-gray-500 font-extrabold rounded-xl text-xs hover:bg-gray-100 transition">Reset</a>
             </form>

             <a href="{{ route('reports.export', request()->all()) }}" class="flex items-center px-8 py-3 bg-blue-50 text-blue-700 rounded-xl font-extrabold text-xs hover:bg-blue-100 transition shadow-sm border border-blue-100">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF (.pdf)
             </a>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/30">
                        <th class="px-8 py-5 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest text-center w-16">No</th>
                        <th class="px-8 py-5 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Event & Kategori</th>
                        <th class="px-8 py-5 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Penyelenggara</th>
                        <th class="px-8 py-5 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Partisipan</th>
                        <th class="px-8 py-5 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Tingkat Okupansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($events as $index => $event)
                    <tr class="hover:bg-gray-50/20 transition">
                         <td class="px-8 py-5 text-center text-sm font-bold text-gray-400">{{ $index + 1 }}</td>
                         <td class="px-8 py-5">
                             <span class="block font-bold text-gray-900 group-hover:text-blue-600 transition">{{ $event->title }}</span>
                             <span class="inline-flex px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md text-[9px] font-extrabold uppercase mt-1">{{ $event->category }}</span>
                         </td>
                         <td class="px-8 py-5">
                             <div class="flex items-center">
                                 <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-[10px] font-extrabold mr-3">
                                     {{ substr($event->organizer->name, 0, 1) }}
                                 </div>
                                 <span class="text-sm font-medium text-gray-600">{{ $event->organizer->name }}</span>
                             </div>
                         </td>
                         <td class="px-8 py-5 text-sm font-extrabold text-gray-900">{{ $event->participants_count }}</td>
                         <td class="px-8 py-5">
                            @php 
                                $quota = ($event->detail && $event->detail->quota > 0) ? $event->detail->quota : 1;
                                $percent = min(100, round(($event->participants_count / $quota) * 100));
                            @endphp
                            <div class="flex items-center space-x-3">
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden max-w-[100px]">
                                    <div class="h-full @if($percent > 80) bg-green-500 @elseif($percent > 40) bg-blue-500 @else bg-orange-500 @endif rounded-full" style="width:{{ $percent }}%"></div>
                                </div>
                                <span class="text-[10px] font-extrabold @if($percent > 80) text-green-600 @elseif($percent > 40) text-blue-600 @else text-orange-600 @endif">{{ $percent }}%</span>
                            </div>
                         </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center text-gray-400 font-medium italic">Belum ada data event terpilih.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
