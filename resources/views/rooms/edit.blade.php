<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('rooms.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Modify <span class="text-indigo-600">Asset Record</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Adjust physical infrastructure specifications</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl animate-fade-in-up">
        <form action="{{ route('rooms.update', $room->id) }}" method="POST" class="space-y-10">
            @csrf
            @method('PATCH')
            
            <div class="card-premium p-10 md:p-14 border-none shadow-indigo-900/5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Basic Info -->
                    <div class="space-y-8">
                        <div class="flex items-center gap-4 mb-2">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black">01</div>
                            <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase tracking-widest">Base Identity</h3>
                        </div>
                        
                        <div class="group">
                            <label for="name" class="label-premium">Venue Designation</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $room->name) }}" required
                                class="input-premium"
                                placeholder="e.g. Grand UVERS Ballroom">
                            @error('name') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="group">
                            <label for="code" class="label-premium">Operational Code</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $room->code) }}" required
                                class="input-premium"
                                placeholder="e.g. BRL-01">
                            @error('code') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Location & Capacity -->
                    <div class="space-y-8">
                        <div class="flex items-center gap-4 mb-2">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-black">02</div>
                            <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase tracking-widest">Spatial Metrics</h3>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="group">
                                <label for="building" class="label-premium">Complex/Building</label>
                                <input type="text" name="building" id="building" value="{{ old('building', $room->building) }}"
                                    class="input-premium"
                                    placeholder="Block A">
                            </div>
                            <div class="group">
                                <label for="floor" class="label-premium">Level/Floor</label>
                                <input type="text" name="floor" id="floor" value="{{ old('floor', $room->floor) }}"
                                    class="input-premium"
                                    placeholder="Tier 2">
                            </div>
                        </div>

                        <div class="group">
                            <label for="capacity" class="label-premium">Flow Capacity</label>
                            <div class="relative">
                                <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $room->capacity) }}" required min="0"
                                    class="input-premium pl-14">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <span class="absolute right-6 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Units</span>
                            </div>
                            @error('capacity') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-16 pt-12 border-t border-slate-50">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black">03</div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase tracking-widest">Amenities Log</h3>
                    </div>
                    
                    <div class="group">
                        <label class="label-premium">Asset List (Comma Delimited)</label>
                        <textarea name="facilities_input" id="facilities_input" rows="3"
                            class="input-premium py-5"
                            placeholder="e.g. AC 2PK, Laser Projector, Fiber WiFi, Sound System 5000W...">{{ old('facilities_input', $room->facilities ? implode(', ', $room->facilities) : '') }}</textarea>
                        <p class="mt-4 text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] italic flex items-center">
                            <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Asset items will be tokenized automatically upon record commit
                        </p>
                    </div>
                </div>

                <div class="mt-10 flex items-center p-8 bg-indigo-50/30 rounded-3xl border border-indigo-100/50 group hover:bg-indigo-50/50 transition-all duration-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                        class="w-6 h-6 text-indigo-600 bg-white border-slate-200 rounded-lg focus:ring-indigo-500/20 transition-all cursor-pointer">
                    <label for="is_active" class="ml-5 text-[11px] font-black text-indigo-700 uppercase tracking-[0.2em] cursor-pointer select-none">Authorize immediate operational availability</label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pb-20">
                <a href="{{ route('rooms.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 h-16 px-10">
                    Abort Protocol
                </a>
                <button type="submit" class="btn-premium btn-indigo h-16 px-12">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Synchronize Record
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

