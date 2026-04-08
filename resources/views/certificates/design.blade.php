<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('events.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Studio <span class="text-indigo-600">Desain Sertifikat</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Arsitek tata letak presisi untuk kredensial digital</p>
            </div>
        </div>
    </x-slot>

    <div x-data="certificateDesigner()" class="space-y-10 animate-fade-in-up">
        <!-- Dashboard Header Info -->
        <div class="card-premium p-8 bg-white relative overflow-hidden border-none shadow-indigo-900/5 hover:shadow-indigo-500/10 transition-all duration-500">
            <div class="absolute -right-24 -top-24 w-80 h-80 bg-indigo-50 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-[1.5rem] bg-slate-50 border border-slate-100 flex items-center justify-center overflow-hidden shadow-inner">
                        @if($event->thumbnail)
                            <img src="{{ Storage::url($event->thumbnail) }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        @endif
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 rounded-lg text-[10px] font-black uppercase tracking-widest text-indigo-600 border border-indigo-100/50 mb-4 leading-none">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                            Sistem Desain Aktif
                        </div>
                        <h3 class="text-2xl font-black tracking-tight mb-1 text-slate-800">{{ $event->title }}</h3>
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] leading-none">Kategori: {{ $event->category }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <form action="{{ route('certificates.generate', $event->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="btn-premium bg-emerald-500 text-white hover:bg-emerald-600 h-16 px-10 text-xs shadow-xl shadow-emerald-500/20" onclick="return confirm('Terbitkan sertifikat untuk semua peserta yang hadir?')">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Terbitkan Sertifikat
                        </button>
                    </form>
                    <button @click="save()" class="btn-premium btn-indigo h-16 px-10 text-xs shadow-xl shadow-indigo-500/20">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-10">
            <!-- Left: Mockup Preview -->
            <div class="xl:col-span-8">
                <div class="card-premium p-1 bg-slate-50 border-none shadow-indigo-900/5 sticky top-32">
                    <div class="bg-white rounded-[2.25rem] p-8 md:p-14 overflow-hidden flex flex-col items-center">
                        <div class="mb-10 flex items-center justify-between w-full">
                            <div>
                                <h4 class="font-black text-slate-800 text-sm uppercase tracking-widest flex items-center mb-1">
                                    <svg class="w-5 h-5 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Pratinjau Desain
                                </h4>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-8">Kanvas A4 Landscape (Metrik Standar)</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <template x-if="config.bg_image">
                                    <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 border border-emerald-100 px-4 py-2 rounded-xl shadow-sm flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Asset Sinkron
                                    </span>
                                </template>
                            </div>
                        </div>

                        <!-- The A4 Sheet Canvas -->
                        <div class="relative bg-white shadow-2xl shadow-slate-900/10 border border-slate-200 overflow-hidden w-full max-w-[842px] transition-all duration-500"
                             :style="`aspect-ratio: 1.414 / 1; border-radius: 4px;`" id="preview-container">
                            
                            <!-- Background Image -->
                            <img :src="config.bg_image" x-show="config.bg_image" class="absolute inset-0 w-full h-full object-cover">
                            
                            <!-- Fields -->
                            <div class="absolute cursor-move select-none text-center font-black"
                                 :style="`left: ${config.title_x}%; top: ${config.title_y}%; color: ${config.title_color}; font-size: ${config.title_size}px; transform: translate(-50%, -50%); width: 80%; line-height: 1.1;`"
                                 @mousedown="startDrag($event, 'title')">
                                {{ strtoupper($event->title) }}
                            </div>

                            <div class="absolute cursor-move select-none animate-pulse-slow font-black"
                                 :style="`left: ${config.name_x}%; top: ${config.name_y}%; color: ${config.name_color}; font-size: ${config.name_size}px; transform: translate(-50%, -50%); text-shadow: 0 0 10px rgba(255,255,255,0.5);`"
                                 @mousedown="startDrag($event, 'name')"
                                 x-text="'Mahasiswa Contoh, S.Kom'">
                            </div>

                            <div class="absolute cursor-move select-none font-bold"
                                 :style="`left: ${config.prodi_x}%; top: ${config.prodi_y}%; color: ${config.prodi_color}; font-size: ${config.prodi_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'prodi')"
                                 x-text="'Program Studi Teknik Informatika'">
                            </div>

                            <div class="absolute cursor-move select-none font-bold"
                                 :style="`left: ${config.info_x}%; top: ${config.info_y}%; color: ${config.info_color}; font-size: ${config.info_size}px; transform: translate(-50%, -50%); width: 70%;`"
                                 @mousedown="startDrag($event, 'info')"
                                 x-text="config.info_text">
                            </div>

                            <div class="absolute cursor-move select-none font-bold italic"
                                 :style="`left: ${config.date_x}%; top: ${config.date_y}%; color: ${config.date_color}; font-size: ${config.date_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'date')"
                                 x-text="config.date_text">
                            </div>

                            <div class="absolute cursor-move select-none"
                                 :style="`left: ${config.number_x}%; top: ${config.number_y}%; color: ${config.number_color}; font-size: ${config.number_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'number')">
                                No: 001/SERT/UVERS/{{ date('Y') }}
                            </div>

                            <div class="absolute cursor-move select-none text-center"
                                 :style="`left: ${config.signatory_x}%; top: ${config.signatory_y}%; color: ${config.signatory_color}; font-size: ${config.signatory_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'signatory')">
                                <p class="font-black mb-1" :text="config.signatory_name || 'Nama Penandatangan'">Nama Penandatangan</p>
                                <p class="font-bold opacity-80" :text="config.signatory_title || 'Jabatan'">Jabatan</p>
                            </div>

                            <div class="absolute bg-slate-100 shadow-md border border-slate-200 flex items-center justify-center p-4 rounded-2xl"
                                 :style="`left: ${config.qr_x}%; top: ${config.qr_y}%; width: 100px; height: 100px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'qr')">
                                <svg class="w-full h-full text-slate-300" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v2h-2v-2zm3 3h3v2h-3v-2zm-3 0h2v2h-2v-2zm3 3h3v2h-3v-2zm-3 0h2v2h-2v-2z"></path></svg>
                            </div>
                        </div>
                        
                        <div class="mt-10 flex items-center gap-4 px-8 py-5 bg-indigo-50 border border-indigo-100 rounded-2xl w-full translate-y-4">
                            <div class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-pulse"></div>
                            <p class="text-[10px] font-black text-indigo-700 uppercase tracking-widest leading-none">Petunjuk: <span class="font-bold normal-case tracking-normal text-slate-500 italic">Geser elemen langsung pada kanvas untuk mengatur posisi.</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Controls Panel -->
            <div class="xl:col-span-4 space-y-6">
                <!-- Assets -->
                <div class="card-premium p-8 bg-white border-none shadow-indigo-900/5">
                    <h4 class="font-black text-slate-800 text-[10px] uppercase tracking-[0.2em] flex items-center mb-6 leading-none border-l-4 border-indigo-600 pl-4">Aset Utama</h4>
                    <div class="space-y-4">
                        <div class="relative h-40 bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center p-6 hover:border-indigo-300 hover:bg-indigo-50/30 transition-all cursor-pointer group"
                             onclick="document.getElementById('bg_image_input').click()">
                            <template x-if="config.bg_image">
                                <img :src="config.bg_image" class="absolute inset-0 w-full h-full object-cover rounded-[1.45rem] group-hover:opacity-20 transition-opacity">
                            </template>
                            <div class="relative z-10 flex flex-col items-center group-hover:scale-105 transition-transform duration-500 text-center">
                                <svg class="w-8 h-8 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-[9px] font-black text-slate-400 group-hover:text-slate-800 uppercase tracking-[0.2em]">Pilih Latar Belakang (PNG/JPG)</p>
                            </div>
                            <input type="file" id="bg_image_input" class="hidden" accept="image/*" @change="uploadBg($event)">
                        </div>
                    </div>
                </div>

                <!-- Customizer Accordion -->
                <div class="card-premium p-1.5 bg-white border-none shadow-indigo-900/5">
                    <div class="space-y-1.5 overflow-y-auto max-h-[60vh] custom-scrollbar pr-1">
                        <!-- Signatory Info (Special) -->
                        <div x-data="{ open: false }" class="bg-indigo-50/30 rounded-2xl overflow-hidden border border-indigo-100">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-5 hover:bg-white transition-colors text-left">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-extrabold text-[10px] shadow-lg">SIGN</div>
                                    <span class="text-[10px] font-black text-slate-700 uppercase tracking-[0.2em]">Penandatangan</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-5 pt-0 space-y-4 animate-fade-in-up">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block leading-none">Nama Lengkap & Gelar</label>
                                    <input type="text" x-model="config.signatory_name" placeholder="Contoh: Dr. Andi, M.Kom" class="input-premium py-2 px-4 text-xs font-black h-10 shadow-none border-slate-100">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block leading-none">Jabatan Operasional</label>
                                    <input type="text" x-model="config.signatory_title" placeholder="Contoh: Dekan Fakultas Teknik" class="input-premium py-2 px-4 text-xs font-black h-10 shadow-none border-slate-100">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Ukuran (px)</label>
                                        <input type="number" x-model="config.signatory_size" class="w-full h-10 bg-white border border-slate-100 rounded-xl px-4 text-xs font-black">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Warna (Hex)</label>
                                        <input type="color" x-model="config.signatory_color" class="w-full h-10 bg-white border border-slate-100 rounded-xl p-1 cursor-pointer">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Repeatable Settings Generator -->
                        <template x-for="field in fields" :key="field.id">
                            <div x-data="{ open: false }" class="bg-white rounded-2xl overflow-hidden border border-slate-100">
                                <button @click="open = !open" class="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors text-left">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-extrabold text-[10px] shadow-sm border"
                                             :class="field.class" x-text="field.short"></div>
                                        <span class="text-[10px] font-black text-slate-700 uppercase tracking-[0.2em]" x-text="field.label"></span>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="open" class="p-5 pt-0 grid grid-cols-2 gap-4 animate-fade-in-up">
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Ukuran (px)</label>
                                        <input type="number" x-model="config[field.id + '_size']" class="w-full h-10 bg-slate-50 border border-slate-100 rounded-xl px-4 text-xs font-black focus:bg-white transition-colors">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Warna (Hex)</label>
                                        <input type="color" x-model="config[field.id + '_color']" class="w-full h-10 bg-white border border-slate-100 rounded-xl p-1 cursor-pointer shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Info Content (Special Text) -->
                        <div x-data="{ open: false }" class="bg-white rounded-2xl overflow-hidden border border-slate-100">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors text-left">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 font-extrabold text-[10px]">TXT</div>
                                    <span class="text-[10px] font-black text-slate-700 uppercase tracking-[0.2em]">Keterangan Sertifikasi</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-5 pt-0 space-y-4">
                                <textarea x-model="config.info_text" rows="2" class="w-full bg-slate-50 border border-slate-100 rounded-xl p-4 text-xs font-black focus:bg-white transition-colors resize-none"></textarea>
                                <div class="grid grid-cols-2 gap-4">
                                    <input type="number" x-model="config.info_size" class="h-10 bg-slate-50 border border-slate-100 rounded-xl px-4 text-xs font-black">
                                    <input type="color" x-model="config.info_color" class="w-full h-10 bg-white border border-slate-100 rounded-xl p-1 cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matrix Monitor -->
                <div class="card-premium p-6 bg-slate-900 border-none shadow-xl shadow-indigo-900/20 group">
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-indigo-400 mb-4 flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                        Monitor Matriks Presisi
                    </p>
                    <div class="grid grid-cols-2 gap-2 text-[10px]">
                        <div class="p-2 bg-white/5 rounded-lg border border-white/5 flex justify-between">
                            <span class="text-slate-500">NAMA_X</span>
                            <span class="text-white font-black" x-text="config.name_x + '%'"></span>
                        </div>
                        <div class="p-2 bg-white/5 rounded-lg border border-white/5 flex justify-between">
                            <span class="text-slate-500">NAMA_Y</span>
                            <span class="text-white font-black" x-text="config.name_y + '%'"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function certificateDesigner() {
            return {
                config: {
                    ...{
                        title_x: 50, title_y: 20, title_size: 24, title_color: '#1e293b',
                        name_x: 50, name_y: 45, name_size: 48, name_color: '#4f46e5',
                        prodi_x: 50, prodi_y: 55, prodi_size: 18, prodi_color: '#64748b',
                        info_x: 50, info_y: 65, info_size: 14, info_color: '#94a3b8', info_text: 'Diberikan Atas Kehadirannya Sebagai Peserta',
                        date_x: 75, date_y: 80, date_size: 14, date_color: '#1e293b',
                        number_x: 10, number_y: 10, number_size: 10, number_color: '#94a3b8',
                        signatory_x: 75, signatory_y: 88, signatory_size: 14, signatory_color: '#1e293b',
                        signatory_name: '', signatory_title: '',
                        qr_x: 10, qr_y: 90,
                        bg_image: null
                    },
                    ...(@json($template->layout_config))
                },
                fields: [
                    { id: 'title', label: 'Judul Event', short: 'HDR', class: 'bg-slate-900 text-white' },
                    { id: 'name', label: 'Nama Peserta', short: 'NAME', class: 'bg-indigo-50 text-indigo-700 border-indigo-100' },
                    { id: 'prodi', label: 'Program Studi', short: 'STUDI', class: 'bg-emerald-50 text-emerald-700 border-emerald-100' },
                    { id: 'date', label: 'Tempat & Tanggal', short: 'DATE', class: 'bg-amber-50 text-amber-700 border-amber-100' },
                    { id: 'number', label: 'No. Sertifikat', short: 'NUM', class: 'bg-rose-50 text-rose-700 border-rose-100' },
                ],
                dragging: null,
                bgFile: null,
                
                uploadBg(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    this.bgFile = file;
                    const reader = new FileReader();
                    reader.onload = (f) => { this.config.bg_image = f.target.result; };
                    reader.readAsDataURL(file);
                },

                startDrag(e, field) {
                    this.dragging = field;
                    const container = document.getElementById('preview-container').getBoundingClientRect();
                    const onMove = (moveEvent) => {
                        if (!this.dragging) return;
                        let x = ((moveEvent.clientX - container.left) / container.width) * 100;
                        let y = ((moveEvent.clientY - container.top) / container.height) * 100;
                        this.config[this.dragging + '_x'] = parseFloat(Math.max(0, Math.min(100, x)).toFixed(2));
                        this.config[this.dragging + '_y'] = parseFloat(Math.max(0, Math.min(100, y)).toFixed(2));
                    };
                    const onUp = () => {
                        this.dragging = null;
                        document.removeEventListener('mousemove', onMove);
                        document.removeEventListener('mouseup', onUp);
                    };
                    document.addEventListener('mousemove', onMove);
                    document.addEventListener('mouseup', onUp);
                },

                save() {
                    const formData = new FormData();
                    formData.append('layout_config', JSON.stringify(this.config));
                    if(this.bgFile) formData.append('background', this.bgFile);
                    
                    fetch('{{ route('certificates.update', $event->id) }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        alert(data.message);
                        window.location.reload();
                    })
                    .catch(e => alert('Gagal menyinkronkan ke pusat data.'));
                }
            }
        }
    </script>

    <style>
        .animate-pulse-slow { animation: pulse-border 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse-border { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</x-dashboard-layout>
