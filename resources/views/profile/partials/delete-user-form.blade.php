<section class="space-y-6">
    <button
        class="px-8 py-4 bg-red-50 text-red-600 font-extrabold rounded-2xl border border-red-100 hover:bg-red-600 hover:text-white transition shadow-sm uppercase text-xs tracking-widest"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Hapus Akun Permanen') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10 md:p-14 text-left">
            @csrf
            @method('delete')

            <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">
                {{ __('Apakah Anda yakin ingin menghapus akun ini?') }}
            </h2>

            <p class="mt-4 text-sm font-bold text-gray-500 leading-relaxed">
                {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun Anda secara permanen.') }}
            </p>

            <div class="mt-8">
                <label for="password" class="block text-xs font-extrabold text-gray-400 uppercase tracking-widest mb-3 leading-none">Kata Sandi Konfirmasi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-red-500 font-bold text-gray-900 transition"
                    placeholder="{{ __('Masukkan Password Anda') }}"
                />
                @error('password', 'userDeletion') <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="mt-10 flex justify-end space-x-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-8 py-4 bg-white text-gray-500 font-extrabold rounded-2xl border border-gray-100 hover:bg-gray-50 transition shadow-sm uppercase text-xs tracking-widest">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="px-10 py-4 bg-red-600 text-white font-extrabold rounded-2xl shadow-xl shadow-red-500/20 hover:bg-red-700 transition transform active:scale-95 flex items-center uppercase text-xs tracking-[0.2em]">
                    {{ __('Hapus Sekarang') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
