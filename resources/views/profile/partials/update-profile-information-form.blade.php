<section>
    <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition">
            @error('name') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition">
            @error('email') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100">
                    <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">Email belum diverifikasi.</p>
                    <button form="send-verification" class="mt-2 text-xs font-black text-amber-900 underline uppercase tracking-widest hover:text-amber-700 transition">
                        Klik di sini untuk mengirim ulang email verifikasi.
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-bold text-green-600 uppercase tracking-wider">Link verifikasi baru telah dikirim.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center uppercase text-xs tracking-[0.2em]">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-black text-green-600 uppercase tracking-widest"
                >Berhasil Disimpan.</p>
            @endif
        </div>
    </form>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>
</section>
