<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Form Area -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:p-10">
            <h3 class="text-xl font-extrabold text-gray-900 mb-8 flex items-center tracking-tight">
                <span class="w-2 h-8 bg-blue-600 rounded-full mr-3"></span>
                Informasi Dasar
            </h3>
            
            <div class="space-y-6">
                <div>
                    <x-input-label for="title" value="Judul Event" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="title" name="title" type="text" class="block w-full rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 transition-all py-4 px-6" :value="old('title', $event->title ?? '')" required placeholder="Contoh: Seminar Nasional AI 2026" />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Lengkap" class="font-bold text-gray-700 mb-2" />
                    <textarea id="description" name="description" rows="10" class="block w-full rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 transition-all py-4 px-6" required placeholder="Jelaskan detail kegiatan, benefit, dan informasi penting lainnya...">{{ old('description', $event->description ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="category" value="Kategori" class="font-bold text-gray-700 mb-2" />
                        <select name="category" id="category" class="block w-full rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 transition-all py-4 px-6 appearance-none">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category', $event->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="level" value="Tingkat" class="font-bold text-gray-700 mb-2" />
                        <select name="level" id="level" class="block w-full rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-blue-500 focus:border-blue-500 transition-all py-4 px-6 appearance-none">
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl }}" {{ old('level', $event->level ?? '') == $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:p-10">
            <h3 class="text-xl font-extrabold text-gray-900 mb-8 flex items-center tracking-tight">
                <span class="w-2 h-8 bg-indigo-600 rounded-full mr-3"></span>
                Target Peserta (Targeting)
            </h3>
            
            <div x-data="{ 
                targets: {{ json_encode(old('targets', $event ? $event->targets->map(fn($t) => ['type' => $t->targetable_type == \App\Models\Fakultas::class ? 'Fakultas' : 'Prodi', 'id' => $t->targetable_id]) : [])) }},
                addTarget() { this.targets.push({ type: 'Fakultas', id: '' }) },
                removeTarget(index) { this.targets.splice(index, 1) }
            }">
                <div class="space-y-4">
                    <template x-for="(target, index) in targets" :key="index">
                        <div class="flex flex-col md:flex-row gap-4 p-6 bg-gray-50 rounded-2xl border border-gray-100 relative group">
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tipe Target</label>
                                <select :name="'targets['+index+'][type]'" x-model="target.type" class="w-full rounded-xl border-gray-200 bg-white focus:ring-blue-500 text-sm py-3 px-4 transition-all">
                                    <option value="Fakultas">Fakultas</option>
                                    <option value="Prodi">Program Studi (Prodi)</option>
                                </select>
                            </div>
                            <div class="flex-[2]">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Pilih Unit</label>
                                <select :name="'targets['+index+'][id]'" x-model="target.id" class="w-full rounded-xl border-gray-200 bg-white focus:ring-blue-500 text-sm py-3 px-4 transition-all" required>
                                    <option value="">-- Pilih --</option>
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
                            <button type="button" @click="removeTarget(index)" class="self-end md:self-center w-10 h-10 rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </template>

                    <button type="button" @click="addTarget()" class="w-full py-4 border-2 border-dashed border-gray-200 rounded-2xl text-gray-400 hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50 transition font-bold text-sm flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah Target Peserta Khusus
                    </button>
                    <p class="text-xs text-gray-400 font-medium italic mt-2">* Kosongkan jika event terbuka untuk seluruh mahasiswa universitas.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Area -->
    <div class="space-y-8">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-extrabold text-gray-900 mb-6 flex items-center tracking-tight">
                <span class="w-1.5 h-6 bg-orange-500 rounded-full mr-3"></span>
                Waktu & Lokasi
            </h3>
            
            <div class="space-y-6">
                <div>
                    <x-input-label for="start_date" value="Waktu Mulai" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="start_date" name="start_date" type="datetime-local" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('start_date', $event && $event->detail ? \Carbon\Carbon::parse($event->detail->start_date)->format('Y-m-d\TH:i') : '')" required />
                </div>
                <div>
                    <x-input-label for="end_date" value="Waktu Selesai" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="end_date" name="end_date" type="datetime-local" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('end_date', $event && $event->detail ? \Carbon\Carbon::parse($event->detail->end_date)->format('Y-m-d\TH:i') : '')" required />
                </div>
                <div>
                    <x-input-label for="registration_deadline" value="Batas Pendaftaran" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="registration_deadline" name="registration_deadline" type="datetime-local" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('registration_deadline', $event && $event->detail ? \Carbon\Carbon::parse($event->detail->registration_deadline)->format('Y-m-d\TH:i') : '')" required />
                </div>
                <div>
                    <x-input-label for="location" value="Lokasi / Venue" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="location" name="location" type="text" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('location', $event->detail->location ?? '')" required placeholder="Contoh: Aula Lt. 4 / Zoom Meeting" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-extrabold text-gray-900 mb-6 flex items-center tracking-tight">
                <span class="w-1.5 h-6 bg-green-500 rounded-full mr-3"></span>
                Biaya & Kuota
            </h3>
            
            <div class="space-y-6">
                <div>
                    <x-input-label for="cost" value="Biaya (Rp)" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="cost" name="cost" type="number" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('cost', $event->detail->cost ?? 0)" required />
                    <p class="text-[10px] text-gray-400 font-bold mt-2 tracking-widest uppercase">Isi 0 jika Gratis</p>
                </div>
                <div>
                    <x-input-label for="quota" value="Kuota Peserta" class="font-bold text-gray-700 mb-2" />
                    <x-text-input id="quota" name="quota" type="number" class="block w-full rounded-xl border-gray-100 bg-gray-50 focus:bg-white text-sm" :value="old('quota', $event->detail->quota ?? 0)" required />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-extrabold text-gray-900 mb-6 flex items-center tracking-tight">
                <span class="w-1.5 h-6 bg-blue-500 rounded-full mr-3"></span>
                Thumbnail
            </h3>
            
            <div class="space-y-4">
                @if($event && $event->thumbnail)
                    <div class="mb-4">
                        <img src="{{ Storage::url($event->thumbnail) }}" class="w-full h-32 object-cover rounded-2xl border border-gray-100 shadow-sm">
                    </div>
                @endif
                <div class="relative group cursor-pointer">
                    <input type="file" name="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                    <div class="w-full py-8 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center text-gray-400 group-hover:border-blue-500 group-hover:text-blue-600 transition">
                        <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs font-bold uppercase tracking-widest">Pilih Gambar</span>
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 font-medium">Format: JPG, PNG, WEBP. Maks: 2MB.</p>
            </div>
        </div>
    </div>
</div>
