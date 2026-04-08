<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('prodi.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Modify <span class="text-indigo-600">Program Domain</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Update academic study program index specifications</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl animate-fade-in-up">
        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST" class="space-y-10">
            @csrf
            @method('PATCH')
            
            <div class="card-premium p-10 md:p-14 border-none shadow-indigo-900/5">
                <div class="space-y-10">
                    <div class="group">
                        <label for="fakultas_id" class="label-premium">Parent Faculty Cluster</label>
                        <select name="fakultas_id" id="fakultas_id" required
                            class="input-premium appearance-none">
                            <option value="">-- Select Parent Cluster --</option>
                            @foreach($fakultas as $f)
                                <option value="{{ $f->id }}" {{ old('fakultas_id', $prodi->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                        @error('fakultas_id') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    <div class="group">
                        <label for="name" class="label-premium">Program Domain Designation</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $prodi->name) }}" required
                            class="input-premium"
                            placeholder="e.g. Informatics Engineering">
                        @error('name') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    <div class="group">
                        <label for="code" class="label-premium">Domain Identity Code</label>
                        <input type="text" name="code" id="code" value="{{ old('code', $prodi->code) }}" required
                            class="input-premium"
                            placeholder="e.g. INF">
                        @error('code') <p class="mt-3 text-[10px] font-black text-rose-500 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pb-20">
                <a href="{{ route('prodi.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-50 h-16 px-10">
                    Abort Protocol
                </a>
                <button type="submit" class="btn-premium btn-indigo h-16 px-12">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Synchronize Domain
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

