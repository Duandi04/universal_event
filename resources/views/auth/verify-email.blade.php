<x-guest-layout>
    <div class="mb-8 text-left">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Verifikasi <span class="text-blue-600">Email Anda</span></h2>
        <p class="mt-3 text-sm font-bold text-gray-500 leading-relaxed">
            Terima kasih telah mendaftar! Sebelum memulai, harap verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan. 
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-green-50 rounded-2xl border border-green-100 px-6">
            <p class="text-xs font-bold text-green-600 uppercase tracking-wider">
                Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat pendaftaran.
            </p>
        </div>
    @endif

    <div class="space-y-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center justify-center uppercase text-xs tracking-[0.2em]">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs font-extrabold text-gray-400 hover:text-gray-900 uppercase tracking-widest transition">
                Keluar Sesi (Log Out)
            </button>
        </form>
    </div>
</x-guest-layout>
