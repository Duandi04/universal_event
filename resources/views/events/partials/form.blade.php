<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Main Form Area -->
    <div class="lg:col-span-2 space-y-10">
        <!-- Basic Information Card -->
        <div class="card-premium p-8 md:p-12 border-none shadow-indigo-900/5 bg-white">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-indigo-600/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight leading-none">Logistik Inti</h3>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-1 leading-none">Metadata primer & identitas kegiatan</p>
                </div>
            </div>
            
            <div class="space-y-8">
                <div class="group">
                    <label for="title" class="label-premium">Judul Strategis</label>
                    <input id="title" name="title" type="text" 
                           class="input-premium py-5" 
                           value="{{ old('title', $event->title ?? '') }}" required placeholder="Contoh: Simposium Internasional Komputasi Kuantum 2026">
                    <x-input-error :messages="$errors->get('title')" class="mt-3" />
                </div>

                <div class="group">
                    <label for="description" class="label-premium">Ringkasan Eksekutif & Narasi</label>
                    <textarea id="description" name="description" rows="12" 
                              class="input-premium py-6 min-h-[300px] leading-relaxed" 
                              required placeholder="Susun narasi yang menarik untuk kegiatan Anda. Jelaskan poin penting, pembicara, dan dampak bagi audiens yang ditargetkan...">{{ old('description', $event->description ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-3" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="group">
                        <label for="category" class="label-premium">Kategori Domain</label>
                        <select name="category" id="category" class="input-premium appearance-none bg-white">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category', $event->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="group">
                        <label for="level" class="label-premium">Tingkat Institusi</label>
                        <select name="level" id="level" class="input-premium appearance-none bg-white">
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl }}" {{ old('level', $event->level ?? '') == $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Targeting Card -->
        <div class="card-premium p-8 md:p-12 border-none shadow-indigo-900/5 bg-white">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-indigo-400 shadow-xl shadow-slate-900/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight leading-none">Penargetan Peserta</h3>
                    <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mt-1 leading-none">Kontrol demografis tersegmen</p>
                </div>
            </div>
            
            <div x-data="{ 
                targets: {{ json_encode(old('targets', isset($event) ? $event->targets->map(fn($t) => ['type' => $t->targetable_type == \App\Models\Fakultas::class ? 'Fakultas' : 'Prodi', 'id' => $t->targetable_id]) : [])) }},
                addTarget() { this.targets.push({ type: 'Fakultas', id: '' }) },
                removeTarget(index) { this.targets.splice(index, 1) }
            }" class="space-y-6">
                <div class="space-y-4">
                    <template x-for="(target, index) in targets" :key="index">
                        <div class="flex flex-col md:flex-row gap-6 p-8 bg-slate-50/50 rounded-[2rem] border border-slate-100 relative group animate-fade-in-up">
                            <div class="flex-1">
                                <label class="label-premium text-[9px] mb-3">Segmen Unit</label>
                                <select :name="'targets['+index+'][type]'" x-model="target.type" class="input-premium py-3 px-5 text-xs appearance-none bg-white">
                                    <option value="Fakultas">Klaster Fakultas</option>
                                    <option value="Prodi">Domain Program Studi</option>
                                </select>
                            </div>
                            <div class="flex-[2]">
                                <label class="label-premium text-[9px] mb-3">Pilih Entitas Spesifik</label>
                                <select :name="'targets['+index+'][id]'" x-model="target.id" class="input-premium py-3 px-5 text-xs appearance-none bg-white font-bold" required>
                                    <option value="">-- Pilih Entitas Target --</option>
                                    <template x-if="target.type === 'Fakultas'">
                                        @foreach($fakultas as $f)
                                            <option value="{{ $f->id }}">{{ $f->name }}</option>
                                        @endforeach
                                    </template>
                                    <template x-if="target.type === 'Prodi'">
                                        @foreach($prodi as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                                        @endforeach
                                    </template>
                                </select>
                            </div>
                            <button type="button" @click="removeTarget(index)" class="self-center md:mt-6 w-12 h-12 rounded-2xl bg-white border border-rose-100 text-rose-500 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center shadow-sm opacity-0 group-hover:opacity-100 transform active:scale-90">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </template>

                    <button type="button" @click="addTarget()" class="w-full py-8 border-2 border-dashed border-slate-200 rounded-[2rem] text-slate-400 hover:border-indigo-500 hover:text-indigo-600 hover:bg-indigo-50/50 transition-all font-black text-[10px] uppercase tracking-[0.3em] flex items-center justify-center group">
                        <svg class="w-5 h-5 mr-3 group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah Filter Target
                    </button>
                    
                    <div class="flex items-center gap-4 px-8 py-5 bg-amber-50/30 border border-amber-100/50 rounded-2xl shadow-sm">
                        <div class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></div>
                        <p class="text-[10px] font-black text-amber-700 uppercase tracking-widest leading-none">Mode Siaran: <span class="font-bold normal-case tracking-normal text-slate-500 italic">Biarkan kosong untuk mengizinkan siaran ke seluruh segmen universitas yang aktif.</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Sticky Controls Area -->
    <div class="space-y-10">
        <!-- Chronology Card -->
        <div class="card-premium p-8 border-none shadow-indigo-900/5 bg-white">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-8 flex items-center">
                <span class="w-2 h-2 rounded-full bg-indigo-500 mr-3"></span> Kronologi
            </h3>
            
            <div class="space-y-8">
                <div class="group">
                    <label for="start_date" class="label-premium text-[9px]">Mulai Sesi</label>
                    <input id="start_date" name="start_date" type="datetime-local" class="input-premium p-4 text-xs font-black shadow-none bg-slate-50/50 border-slate-100" value="{{ old('start_date', (isset($event) && $event->detail) ? \Carbon\Carbon::parse($event->detail->start_date)->format('Y-m-d\TH:i') : '') }}" required>
                </div>
                <div class="group">
                    <label for="end_date" class="label-premium text-[9px]">Selesai Sesi</label>
                    <input id="end_date" name="end_date" type="datetime-local" class="input-premium p-4 text-xs font-black shadow-none bg-slate-50/50 border-slate-100" value="{{ old('end_date', (isset($event) && $event->detail) ? \Carbon\Carbon::parse($event->detail->end_date)->format('Y-m-d\TH:i') : '') }}" required>
                </div>
                <div class="group">
                    <label for="registration_deadline" class="label-premium text-[9px]">Batas Pendaftaran</label>
                    <input id="registration_deadline" name="registration_deadline" type="datetime-local" class="input-premium p-4 text-xs font-black shadow-none bg-slate-50/50 border-slate-100" value="{{ old('registration_deadline', (isset($event) && $event->detail) ? \Carbon\Carbon::parse($event->detail->registration_deadline)->format('Y-m-d\TH:i') : '') }}" required>
                </div>
                
                {{-- Room Management --}}
                <div class="group">
                    <label for="room_id" class="label-premium text-[9px]">Ruangan Inventaris</label>
                    <select name="room_id" id="room_id" class="input-premium p-4 text-xs font-black shadow-none bg-slate-50 border-slate-100 appearance-none flex items-center" required>
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id', $event->detail->room_id ?? '') == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} (Kapasitas: {{ $room->capacity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="group">
                    <label for="location" class="label-premium text-[9px]">Detail Lokasi Tambahan</label>
                    <input id="location" name="location" type="text" class="input-premium p-4 text-xs font-bold shadow-none bg-slate-50/50 border-slate-100" value="{{ old('location', $event->detail->location ?? '') }}" placeholder="Contoh: Lantai 3, Sayap Kanan">
                </div>
            </div>
        </div>

        <!-- Capability Card -->
        <div class="card-premium p-8 border-none shadow-indigo-900/5 bg-white">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-8 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-3"></span> Kapasitas & Biaya
            </h3>
            
            <div class="space-y-8">
                <div class="group">
                    <label for="quota" class="label-premium text-[9px]">Slot Peserta</label>
                    <input id="quota" name="quota" type="number" class="input-premium p-4 text-base font-black shadow-none bg-slate-50/50 border-slate-100" value="{{ old('quota', $event->detail->quota ?? 0) }}" required>
                </div>
                <div class="group">
                    <label for="cost" class="label-premium text-[9px]">Biaya Akses (IDR)</label>
                    <input id="cost" name="cost" type="number" class="input-premium p-4 text-base font-black shadow-none bg-slate-50/50 border-slate-100" value="{{ old('cost', $event->detail->cost ?? 0) }}" required>
                    <p class="text-[9px] text-indigo-400 font-extrabold mt-3 uppercase tracking-tighter">Setel ke 0 untuk akses gratis</p>
                </div>
            </div>
        </div>

        <!-- Asset Card -->
        <div class="card-premium p-8 border-none shadow-indigo-900/5 bg-white">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-8 flex items-center">
                <span class="w-2 h-2 rounded-full bg-sky-500 mr-3"></span> Identitas Visual
            </h3>
            
            <div class="space-y-6">
                @if(isset($event) && $event->thumbnail)
                    <div class="relative group/thumb h-48 overflow-hidden rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-100">
                        <img src="{{ Storage::url($event->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent flex items-end p-6">
                            <span class="text-[10px] font-black text-white uppercase tracking-widest">Identitas Aktif</span>
                        </div>
                    </div>
                @endif
                <div class="relative group cursor-pointer h-40">
                    <input type="file" name="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*">
                    <div class="absolute inset-0 border-2 border-dashed border-slate-200 rounded-[2rem] flex flex-col items-center justify-center text-slate-300 group-hover:border-indigo-500 group-hover:text-indigo-600 group-hover:bg-indigo-50/50 transition-all duration-300 z-10">
                        <svg class="w-10 h-10 mb-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2"></path></svg>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em]">Unggah Aset Visual</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl">
                    <div class="w-2 h-2 rounded-full bg-slate-300"></div>
                    <p class="text-[9px] font-bold text-slate-400 tracking-tighter uppercase italic">JPG, PNG, WEBP &bull; BATAS 2MB</p>
                </div>
            </div>
        </div>
    </div>
</div>
