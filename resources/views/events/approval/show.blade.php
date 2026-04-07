<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('events.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-blue-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Review <span class="text-blue-600">Event Approval</span></h1>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
        <!-- Event Details Comparison -->
        <div class="lg:col-span-2 space-y-12">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-8 lg:p-12">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                        <div>
                             <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">{{ $event->title }}</h2>
                             <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Diajukan Oleh: <span class="text-blue-600">{{ $event->organizer->name }}</span> &bull; {{ \Carbon\Carbon::parse($event->updated_at)->diffForHumans() }}</p>
                        </div>
                        <div class="px-6 py-2 bg-orange-50 text-orange-600 rounded-full text-xs font-extrabold uppercase tracking-widest border border-orange-100">
                             {{ $event->status }}
                        </div>
                    </div>

                    <!-- Event Summary Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                                <h4 class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-3">Deskripsi</h4>
                                <p class="text-gray-600 leading-relaxed line-clamp-6 text-sm italic">"{!! nl2br(e($event->description)) !!}"</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                             <div class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="text-sm font-bold text-gray-700">{{ \Carbon\Carbon::parse($event->detail->start_date)->translatedFormat('d F Y, H:i') }}</div>
                             </div>
                             <div class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="text-sm font-bold text-gray-700 line-clamp-1">{{ $event->detail->location }}</div>
                             </div>
                             <div class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mr-4">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="text-sm font-extrabold text-gray-900">Rp {{ number_format($event->detail->cost, 0, ',', '.') }}</div>
                             </div>
                             <div class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="w-10 h-10 rounded-xl bg-green-100 text-green-600 flex items-center justify-center mr-4">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div class="text-sm font-bold text-gray-900">{{ $event->detail->quota }} Peserta</div>
                             </div>
                        </div>
                    </div>

                    <!-- Targeting Details -->
                    @if($event->targets->count() > 0)
                    <div class="mb-12">
                        <h4 class="text-sm font-extrabold text-gray-900 mb-6 flex items-center tracking-tight">
                            <span class="w-1 h-1 rounded-full bg-blue-600 mr-2"></span>
                            Batas Target Peserta
                        </h4>
                        <div class="flex flex-wrap gap-3">
                            @foreach($event->targets as $target)
                            <div class="px-5 py-3 bg-blue-50 text-blue-600 rounded-2xl font-bold text-sm border border-blue-100 flex items-center shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                {{ $target->targetable_type == \App\Models\ProgramStudi::class ? 'Prodi ' . ($target->targetable_id) : 'Fakultas ' . ($target->targetable_id) }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- History Timeline -->
                    <div class="pt-10 border-t border-gray-50">
                        <h4 class="text-sm font-extrabold text-gray-900 mb-10 flex items-center tracking-tight">
                            <span class="w-1 h-1 rounded-full bg-orange-600 mr-2"></span>
                            Riwayat Review & Perubahan
                        </h4>
                        
                        <div class="space-y-8 relative before:absolute before:left-5 before:top-2 before:bottom-2 before:w-0.5 before:bg-gray-100">
                            @forelse($history as $item)
                            <div class="relative pl-12">
                                <div class="absolute left-0 top-1 w-10 h-10 rounded-full border-4 border-white bg-gray-50 flex items-center justify-center shadow-sm">
                                     <span class="w-2.5 h-2.5 rounded-full @if($item->action == 'APPROVE') bg-green-500 @elseif($item->action == 'REJECT') bg-red-500 @else bg-gray-300 @endif"></span>
                                </div>
                                <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">
                                    <div class="flex justify-between items-start mb-3">
                                        <span class="text-sm font-bold text-gray-900">{{ $item->user->name }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($item->created_at)->format('d M H:i') }}</span>
                                    </div>
                                    <div class="text-[10px] font-extrabold text-blue-600 uppercase tracking-[0.1em] mb-2">{{ $item->action }}</div>
                                    <p class="text-sm text-gray-500 italic leading-relaxed">"{!! nl2br(e($item->notes ?? $item->changes)) !!}"</p>
                                </div>
                            </div>
                            @empty
                            <div class="pl-12 text-sm text-gray-400 font-medium italic">Belum ada riwayat untuk event ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Actions Sidebar -->
        <div class="space-y-8 sticky top-24">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
                <h3 class="text-xl font-extrabold text-gray-900 mb-8 border-b border-gray-50 pb-4 tracking-tight">Keputusan Reviewer</h3>
                
                <form action="{{ route('events.approval.approve', $event->id) }}" method="POST" class="space-y-8">
                    @csrf
                    <div>
                        <x-input-label for="notes" value="Catatan / Feedback" class="font-bold text-gray-700 mb-2" />
                        <textarea id="notes" name="notes" rows="6" class="block w-full rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 transition-all text-sm py-4 px-6" placeholder="Berikan catatan perbaikan atau alasan persetujuan..."></textarea>
                    </div>

                    <div class="space-y-4">
                        <button type="submit" class="w-full py-5 bg-green-600 hover:bg-green-700 text-white rounded-2xl font-extrabold shadow-xl shadow-green-500/20 transition transform active:scale-95 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Setujui & Publish
                        </button>

                        <div class="grid grid-cols-2 gap-4">
                            <button type="submit" formaction="{{ route('events.approval.revision', $event->id) }}" class="py-4 bg-orange-50 hover:bg-orange-100 text-orange-600 rounded-2xl font-extrabold transition text-xs border border-orange-100">
                                Minta Revisi
                            </button>
                            <button type="submit" formaction="{{ route('events.approval.reject', $event->id) }}" class="py-4 bg-red-50 hover:bg-red-100 text-red-600 rounded-2xl font-extrabold transition text-xs border border-red-100">
                                Tolak Event
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Quick Info -->
            <div class="p-8 bg-gray-900 rounded-3xl text-white shadow-xl">
                 <h4 class="text-xs font-extrabold uppercase tracking-widest text-gray-400 mb-6">Informasi Cepat</h4>
                 <div class="space-y-6">
                    <div class="flex justify-between items-end border-b border-gray-800 pb-4">
                         <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tipe Biaya</span>
                         <span class="text-sm font-extrabold @if($event->detail->cost == 0) text-green-400 @else text-blue-400 @endif">{{ $event->detail->cost == 0 ? 'Gratis' : 'Berbayar' }}</span>
                    </div>
                    <div class="flex justify-between items-end border-b border-gray-800 pb-4">
                         <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Kategori</span>
                         <span class="text-sm font-extrabold text-white">{{ $event->category }}</span>
                    </div>
                    <div class="flex justify-between items-end">
                         <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tingkat</span>
                         <span class="text-sm font-extrabold text-white">{{ $event->level }}</span>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
