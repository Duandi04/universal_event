<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('events.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-blue-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Perbarui <span class="text-blue-600">Event</span></h1>
        </div>
    </x-slot>

    <div class="mb-8 p-6 bg-blue-50 border border-blue-100 rounded-3xl flex items-center">
        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mr-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-sm font-bold text-blue-700 uppercase tracking-widest tracking-widest">Status Saat Ini: <span class="bg-blue-600 text-white px-3 py-1 rounded-full ml-2">{{ $event->status }}</span></p>
    </div>

    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        @include('events.partials.form')

        <div class="mt-12 flex items-center justify-end space-x-4">
            <a href="{{ route('events.index') }}" class="px-8 py-4 bg-white text-gray-500 font-extrabold rounded-2xl border border-gray-100 hover:bg-gray-50 transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-extrabold rounded-2xl shadow-xl shadow-indigo-500/20 hover:bg-indigo-700 transition transform active:scale-95 flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.586m10.366 2.134a9 9 0 11-1.414-7l-1.414 1.414M11 2v4h4"></path></svg>
                Perbarui Event
            </button>
        </div>
    </form>
</x-dashboard-layout>
