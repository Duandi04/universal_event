<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('events.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-blue-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Buat <span class="text-blue-600">Event Baru</span></h1>
        </div>
    </x-slot>

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        @include('events.partials.form')

        <div class="mt-12 flex items-center justify-end space-x-4">
            <a href="{{ route('events.index') }}" class="px-8 py-4 bg-white text-gray-500 font-extrabold rounded-2xl border border-gray-100 hover:bg-gray-50 transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition transform active:scale-95 flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Simpan sebagai Draft
            </button>
        </div>
    </form>
</x-dashboard-layout>
