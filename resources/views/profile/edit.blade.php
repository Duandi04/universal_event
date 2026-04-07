<x-dashboard-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Pengaturan <span class="text-blue-600">Profil</span></h1>
    </x-slot>

    <div class="space-y-10">
        <!-- Profile Info -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 md:p-14">
            <div class="max-w-2xl text-left">
                <header class="mb-10 text-left">
                    <h2 class="text-lg font-extrabold text-gray-900 flex items-center">
                        <span class="w-1.5 h-6 bg-blue-600 rounded-full mr-3"></span>
                        Informasi Profil
                    </h2>
                    <p class="mt-2 text-sm font-bold text-gray-400">Perbarui informasi profil akun Anda dan alamat email.</p>
                </header>
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Password -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 md:p-14">
            <div class="max-w-2xl text-left">
                <header class="mb-10 text-left">
                    <h2 class="text-lg font-extrabold text-gray-900 flex items-center">
                        <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span>
                        Perbarui Kata Sandi
                    </h2>
                    <p class="mt-2 text-sm font-bold text-gray-400">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk menjaga keamanan.</p>
                </header>
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-10 md:p-14">
            <div class="max-w-2xl text-left">
                <header class="mb-10 text-left">
                    <h2 class="text-lg font-extrabold text-gray-900 flex items-center">
                        <span class="w-1.5 h-6 bg-red-600 rounded-full mr-3"></span>
                        Hapus Akun
                    </h2>
                    <p class="mt-2 text-sm font-bold text-gray-400">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
                </header>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-dashboard-layout>
