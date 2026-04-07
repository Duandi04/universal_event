<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\AdminProfile;
use App\Models\DosenProfile;
use App\Models\MahasiswaProfile;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $ftik = Fakultas::where('code', 'FTIK')->first();
        $ti = ProgramStudi::where('code', 'TI')->first();

        // Admin Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@uvers.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('super-admin');
        AdminProfile::create(['user_id' => $admin->id, 'employee_id' => 'EMP001']);

        // Kemahasiswaan
        $kema = User::create([
            'name' => 'Kemahasiswaan',
            'email' => 'kemahasiswaan@uvers.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $kema->assignRole('admin-kemahasiswaan');
        AdminProfile::create(['user_id' => $kema->id, 'employee_id' => 'EMP002']);

        // Dosen
        $dosen = User::create([
            'name' => 'Dosen Teknik',
            'email' => 'dosen@uvers.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $dosen->assignRole('dosen');
        DosenProfile::create([
            'user_id' => $dosen->id, 
            'nidn' => '0011223344', 
            'fakultas_id' => $ftik->id, 
            'prodi_id' => $ti->id
        ]);

        // Kaprodi
        $kaprodi = User::create([
            'name' => 'Kaprodi TI',
            'email' => 'kaprodi@uvers.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $kaprodi->assignRole('kaprodi');
        DosenProfile::create([
            'user_id' => $kaprodi->id, 
            'nidn' => '0011223399', 
            'fakultas_id' => $ftik->id, 
            'prodi_id' => $ti->id
        ]);

        // Student 1
        $mhs = User::create([
            'name' => 'Mahasiswa Contoh',
            'email' => 'mhs@uvers.ac.id',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $mhs->assignRole('peserta');
        MahasiswaProfile::create([
            'user_id' => $mhs->id, 
            'nim' => '2020101001', 
            'fakultas_id' => $ftik->id, 
            'prodi_id' => $ti->id, 
            'semester' => 8, 
            'angkatan' => '2020'
        ]);

        // Seed many students for demo
        for ($i = 2; $i <= 50; $i++) {
            $u = User::create([
                'name' => 'Mahasiswa ' . $i,
                'email' => 'mhs' . $i . '@uvers.ac.id',
                'password' => Hash::make('password'),
            ]);
            $u->assignRole('peserta');
            MahasiswaProfile::create([
                'user_id' => $u->id, 
                'nim' => '2020101' . str_pad($i, 3, '0', STR_PAD_LEFT), 
                'fakultas_id' => $ftik->id, 
                'prodi_id' => $ti->id, 
                'semester' => rand(1, 8), 
                'angkatan' => '202' . rand(0, 3)
            ]);
        }
    }
}
