<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('events.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">
                Certificate <span class="text-indigo-600">Design Studio</span>
            </h2>
        </div>
    </x-slot>

    <div x-data="certificateDesigner()" class="space-y-10 animate-fade-in-up">
        <!-- Dashboard Header Info -->
        <div class="card-premium p-8 bg-slate-900 text-white relative overflow-hidden border-none shadow-indigo-900/40">
            <div class="absolute -right-24 -top-24 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 rounded-lg text-[10px] font-black uppercase tracking-widest text-indigo-300 border border-white/10 mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                        Design Mode Active
                    </div>
                    <h3 class="text-2xl font-black tracking-tight mb-1">{{ $event->title }}</h3>
                    <p class="text-indigo-300 text-xs font-bold uppercase tracking-widest">{{ $event->category }} &bull; Layout Registry #{{ $event->id }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <button @click="save()" class="btn-premium btn-indigo h-14 px-10 text-xs">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Finalize Layout
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-10">
            <!-- Left: Mockup Preview (Center-Stage) -->
            <div class="xl:col-span-8">
                <div class="card-premium p-1 bg-slate-200 border-none shadow-indigo-900/5 sticky top-32">
                    <div class="bg-slate-50 rounded-[2.25rem] p-8 md:p-12 overflow-hidden flex flex-col items-center">
                        <div class="mb-8 flex items-center justify-between w-full">
                            <h4 class="font-black text-slate-800 text-sm uppercase tracking-widest flex items-center">
                                <svg class="w-5 h-5 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Render Preview
                            </h4>
                            <div class="flex items-center gap-2">
                                <template x-if="config.bg_image">
                                    <span class="text-[10px] font-black text-emerald-500 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">Asset Loaded</span>
                                </template>
                                <template x-if="!config.bg_image">
                                    <span class="text-[10px] font-black text-rose-500 uppercase tracking-widest bg-rose-50 px-3 py-1 rounded-lg border border-rose-100">Missing Template</span>
                                </template>
                            </div>
                        </div>

                        <!-- The A4 Sheet Canvas -->
                        <div class="relative bg-white shadow-2xl shadow-slate-900/10 border border-slate-100 overflow-hidden w-full max-w-[842px] transition-all duration-500"
                             :style="`aspect-ratio: 1.414 / 1; border-radius: 4px;`" id="preview-container">
                            
                            <!-- Background Image -->
                            <img :src="config.bg_image" x-show="config.bg_image" class="absolute inset-0 w-full h-full object-cover">
                            
                            <!-- Sample Content -->
                            <!-- Name Field -->
                            <div class="absolute cursor-move select-none animate-pulse-slow"
                                 :style="`left: ${config.name_pos_x}%; top: ${config.name_pos_y}%; color: ${config.name_color}; font-size: ${config.name_font_size}px; transform: translate(-50%, -50%); font-weight: 800; text-shadow: 0 0 10px rgba(255,255,255,0.5);`"
                                 @mousedown="startDrag($event, 'name')">
                                Johnathan Doe, M.Kom
                            </div>

                            <!-- Number Field -->
                            <div class="absolute cursor-move select-none"
                                 :style="`left: ${config.number_pos_x}%; top: ${config.number_pos_y}%; color: ${config.number_color}; font-size: ${config.number_font_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'number')">
                                001/SERT/UVERS/{{ date('Y') }}
                            </div>

                            <!-- Date Field -->
                            <div class="absolute cursor-move select-none"
                                 :style="`left: ${config.date_pos_x}%; top: ${config.date_pos_y}%; color: ${config.date_color}; font-size: ${config.date_font_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'date')">
                                Batam, {{ date('d F Y') }}
                            </div>

                            <!-- Info Field -->
                            <div class="absolute cursor-move select-none text-center leading-relaxed"
                                 :style="`left: ${config.info_pos_x}%; top: ${config.info_pos_y}%; color: ${config.info_color}; font-size: ${config.info_font_size}px; transform: translate(-50%, -50%); width: 70%;`"
                                 @mousedown="startDrag($event, 'info')">
                                For completing the University Milestone Seminar in advanced logistics and modern cloud infrastructure management.
                            </div>

                            <!-- QR Code Placeholder -->
                            <div class="absolute bg-slate-900/5 border border-dashed border-slate-400 flex items-center justify-center p-2 rounded-lg"
                                 :style="`left: ${config.qr_pos_x}%; top: ${config.qr_pos_y}%; width: ${config.qr_size}px; height: ${config.qr_size}px; transform: translate(-50%, -50%);`"
                                 @mousedown="startDrag($event, 'qr')">
                                <svg class="w-full h-full text-slate-800 opacity-20" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v2h-2v-2zm3 3h3v2h-3v-2zm-3 0h2v2h-2v-2zm3 3h3v2h-3v-2zm-3 0h2v2h-2v-2z"></path></svg>
                            </div>
                        </div>
                        
                        <div class="mt-8 flex items-center gap-6 p-4 bg-indigo-50 border border-indigo-100/50 rounded-2xl w-full">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-indigo-600/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0V12m-3-2.5l3-1.5m-3 2.5l-3-1.5m1.5 1.5l1.5-1.5m-1.5 1.5l1.5 1.5m-1.5-1.5V14"></path></svg>
                                </div>
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Precision Drag Active</span>
                            </div>
                            <div class="h-4 w-px bg-slate-200"></div>
                            <p class="text-[10px] font-bold text-slate-400">Click and drag elements directly on the mockup to reposition them in real-time.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Controls Panel -->
            <div class="xl:col-span-4 space-y-8">
                <!-- Assets Card -->
                <div class="card-premium p-8 border-none shadow-indigo-900/5">
                    <h4 class="font-black text-slate-800 text-sm uppercase tracking-widest flex items-center mb-8">
                        <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Main Asset
                    </h4>
                    
                    <div class="space-y-4">
                        <div class="relative h-40 bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center p-6 hover:border-indigo-300 hover:bg-indigo-50/30 transition-all cursor-pointer group"
                             onclick="document.getElementById('bg_image_input').click()">
                            <template x-if="config.bg_image">
                                <img :src="config.bg_image" class="absolute inset-0 w-full h-full object-cover rounded-3xl group-hover:opacity-10 transition-opacity">
                            </template>
                            <svg class="w-10 h-10 text-slate-300 mb-3 group-hover:text-indigo-500 group-hover:scale-110 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="text-[10px] font-black text-slate-400 group-hover:text-indigo-600 uppercase tracking-widest">Re-upload Background Template</p>
                            <input type="file" id="bg_image_input" class="hidden" accept="image/*" @change="uploadBg($event)">
                        </div>
                    </div>
                </div>

                <!-- Field Customization Accordion -->
                <div class="card-premium p-1 bg-white border-none shadow-indigo-900/5">
                    <div class="space-y-1">
                        <!-- Name Settings -->
                        <div x-data="{ open: true }" class="border-b border-slate-50 last:border-0 overflow-hidden">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-7 hover:bg-slate-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 font-bold text-xs">AB</div>
                                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Participant Name</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-7 pt-0 grid grid-cols-2 gap-4 animate-fade-in-up">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Font Size</label>
                                    <input type="number" x-model="config.name_font_size" class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs font-bold p-3 focus:ring-indigo-500">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Color</label>
                                    <input type="color" x-model="config.name_color" class="w-full h-10 bg-slate-50 border-slate-200 rounded-xl p-1 cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- Date Settings -->
                        <div x-data="{ open: false }" class="border-b border-slate-50 last:border-0 overflow-hidden">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-7 hover:bg-slate-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 font-bold text-xs"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Timeline Data</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-7 pt-0 grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Font Size</label>
                                    <input type="number" x-model="config.date_font_size" class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs font-bold p-3">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Color</label>
                                    <input type="color" x-model="config.date_color" class="w-full h-10 bg-slate-50 border-slate-200 rounded-xl p-1">
                                </div>
                            </div>
                        </div>

                        <!-- Number Settings -->
                        <div x-data="{ open: false }" class="border-b border-slate-50 last:border-0 overflow-hidden">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-7 hover:bg-slate-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 font-bold text-xs">#0</div>
                                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Registry Number</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-7 pt-0 grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Font Size</label>
                                    <input type="number" x-model="config.number_font_size" class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs font-bold p-3">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Color</label>
                                    <input type="color" x-model="config.number_color" class="w-full h-10 bg-slate-50 border-slate-200 rounded-xl p-1">
                                </div>
                            </div>
                        </div>

                        <!-- QR Setting -->
                        <div x-data="{ open: false }" class="border-b border-slate-50 last:border-0 overflow-hidden">
                            <button @click="open = !open" class="w-full flex items-center justify-between p-7 hover:bg-slate-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600 font-bold text-xs"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg></div>
                                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest">QR Verification</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" class="p-7 pt-0 grid grid-cols-2 gap-4">
                                <div class="col-span-2 space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Module Size (px)</label>
                                    <input type="number" x-model="config.qr_size" class="w-full bg-slate-50 border-slate-200 rounded-xl text-xs font-bold p-3">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Logs / Debug -->
                <div class="card-premium p-8 bg-[#0f172a] text-[#6366f1] border-none font-mono">
                    <p class="text-[10px] font-black uppercase tracking-widest text-[#94a3b8] mb-4 flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-[#6366f1] animate-ping"></span>
                        Coordinate Sync Status
                    </p>
                    <div class="text-[10px] space-y-2 opacity-80">
                        <p class="flex justify-between"><span>NAME_PTR_X:</span> <span class="text-white" x-text="config.name_pos_x + '%'"></span></p>
                        <p class="flex justify-between"><span>NAME_PTR_Y:</span> <span class="text-white" x-text="config.name_pos_y + '%'"></span></p>
                        <p class="flex justify-between"><span>HASH_PTR_X:</span> <span class="text-white" x-text="config.number_pos_x + '%'"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripting for Canvas Interaction -->
    <script>
        function certificateDesigner() {
            return {
                config: @json($layout),
                dragging: null,
                
                uploadBg(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    
                    const reader = new FileReader();
                    reader.onload = (f) => {
                        this.config.bg_image = f.target.result;
                    };
                    reader.readAsDataURL(file);
                    
                    // Note: Here you'd actually upload to server, 
                    // for now we just show in-memory preview
                },

                startDrag(e, field) {
                    this.dragging = field;
                    const container = document.getElementById('preview-container').getBoundingClientRect();
                    
                    const onMove = (moveEvent) => {
                        if (!this.dragging) return;
                        
                        let x = ((moveEvent.clientX - container.left) / container.width) * 100;
                        let y = ((moveEvent.clientY - container.top) / container.height) * 100;
                        
                        // Constraints
                        x = Math.max(0, Math.min(100, x));
                        y = Math.max(0, Math.min(100, y));
                        
                        this.config[this.dragging + '_pos_x'] = parseFloat(x.toFixed(2));
                        this.config[this.dragging + '_pos_y'] = parseFloat(y.toFixed(2));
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
                    formData.append('layout', JSON.stringify(this.config));
                    
                    fetch('{{ route('certificates.update', $event->id) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        window.location.reload();
                    })
                    .catch(e => {
                        alert('Layout registry synchronization failed. Check system logs.');
                    });
                }
            }
        }
    </script>

    <style>
        .animate-pulse-slow {
            animation: pulse-border 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-border {
            0%, 100% { opacity: 1; }
            50% { opacity: .7; }
        }
    </style>
</x-app-layout>
