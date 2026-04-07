<x-public-layout>
    <div class="max-w-4xl mx-auto px-4 py-20 text-center">
        @if(isset($certificate) && $certificate)
            <div class="mb-12">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2 uppercase tracking-wide">Sertifikat Terverifikasi!</h1>
                <p class="text-gray-500 font-medium tracking-tight">Dokumen ini asli dan diterbitkan oleh UVERS.</p>
            </div>

            <div class="bg-white rounded-3xl shadow-2xl shadow-green-900/10 border border-green-50 border-t-8 border-t-green-500 p-10 text-left">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">Nama Penerima</span>
                            <p class="text-lg font-bold text-gray-900 leading-snug">{{ $certificate->user->name }}</p>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">NIM</span>
                            <p class="text-lg font-bold text-gray-900 leading-snug">{{ $certificate->user->mahasiswaProfile->nim ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">Nomer Sertifikat</span>
                            <p class="text-lg font-bold text-gray-600 leading-snug mono">{{ $certificate->certificate_number }}</p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">Nama Kegiatan</span>
                            <p class="text-lg font-bold text-blue-600 leading-snug italic uppercase">{{ $certificate->event->title }}</p>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">Tanggal Terbit</span>
                            <p class="text-lg font-bold text-gray-900 leading-snug">{{ $certificate->issued_at->translatedFormat('d F Y') }}</p>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5 leading-none">Penyelenggara</span>
                            <p class="text-lg font-bold text-gray-900 leading-snug">{{ $certificate->event->organizer->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-12">
                <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2 uppercase tracking-wide leading-none">Sertifikat Tidak Valid</h1>
                <p class="text-gray-500 font-medium tracking-tight mt-4">Kami tidak dapat menemukan data sertifikat dengan kode tersebut. Pastikan kode QR benar.</p>
                <a href="/" class="inline-block mt-12 px-8 py-3 bg-gray-900 text-white rounded-xl font-bold hover:shadow-lg transition-all text-sm uppercase leading-none">Kembali ke Beranda</a>
            </div>
        @endif
    </div>
</x-public-layout>
