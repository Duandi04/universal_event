<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-6">
            <a href="{{ route('users.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 shadow-sm transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight leading-none">Modify <span class="text-indigo-600">User Profile</span></h1>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">UVERS Account Identity Management #{{ $user->id }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl animate-fade-in-up">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-10">
            @csrf
            @method('PATCH')
            
            <div class="card-premium border-none shadow-indigo-900/5 overflow-hidden">
                <div class="p-10 md:p-14 space-y-12">
                    <!-- Status Indicator -->
                    <div class="flex items-center justify-between p-8 bg-slate-900 rounded-[2rem] border border-white/10 shadow-xl shadow-slate-900/20 group">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-indigo-400 group-hover:rotate-6 transition-transform">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-1">Account Operational Status</p>
                                <p class="text-sm font-black {{ $user->is_active ? 'text-emerald-400' : 'text-rose-400' }} uppercase tracking-widest">
                                    {{ $user->is_active ? 'Authorized & Active' : 'Suspended / Inactive' }}
                                </p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer group/toggle">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $user->is_active ? 'checked' : '' }}>
                            <div class="w-16 h-8 bg-white/10 rounded-full peer peer-checked:after:translate-x-8 rtl:peer-checked:after:-translate-x-8 peer-checked:after:bg-emerald-400 after:content-[''] after:absolute after:top-[6px] after:start-[6px] after:bg-slate-400 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-white/20"></div>
                        </label>
                    </div>

                    <!-- Basic Info Section -->
                    <div class="space-y-10">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black">01</div>
                            <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase tracking-widest">Base Profile</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="group">
                                <label for="name" class="label-premium">Legal Identity Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="input-premium" placeholder="e.g. Dr. John Doe">
                                <x-input-error :messages="$errors->get('name')" class="mt-3" />
                            </div>

                            <div class="group">
                                <label for="email" class="label-premium">Vector Academic Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                    class="input-premium" placeholder="johndoe@uvers.ac.id">
                                <x-input-error :messages="$errors->get('email')" class="mt-3" />
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-slate-50"></div>

                    <!-- Role & Identity Section -->
                    <div class="space-y-10">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-black">02</div>
                            <h3 class="text-lg font-black text-slate-800 tracking-tight uppercase tracking-widest">Access Protocol</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="group">
                                <label for="role" class="label-premium">Permission Hierarchy</label>
                                <select name="role" id="role" required class="input-premium appearance-none">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ strtoupper($role->name) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-3" />
                            </div>

                            <div class="hidden md:block"></div> <!-- Layout Alignment -->

                            <div class="group">
                                <label for="password" class="label-premium">New Access Key (Optional)</label>
                                <input type="password" name="password" id="password"
                                    class="input-premium" placeholder="Leave blank to preserve encryption">
                                <x-input-error :messages="$errors->get('password')" class="mt-3" />
                            </div>

                            <div class="group">
                                <label for="password_confirmation" class="label-premium">Key Confirmation</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="input-premium" placeholder="Re-enter for verification">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Bar -->
                <div class="p-10 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Temporal Registry</p>
                        <p class="text-[11px] font-black text-slate-500 uppercase tracking-tight">Last sync: {{ $user->updated_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('users.index') }}" class="btn-premium bg-white text-slate-500 border border-slate-200 hover:bg-slate-100 h-14 px-8">Discard</a>
                        <button type="submit" class="btn-premium btn-indigo h-14 px-10">
                            Synchronize Identity
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-dashboard-layout>

