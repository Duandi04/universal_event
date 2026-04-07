<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Define permissions
        $permissions = [
            'manage events',
            'approve events',
            'create events',
            'register events',
            'verify certificates',
            'view reports',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Define roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $kemahasiswaan = Role::firstOrCreate(['name' => 'admin-kemahasiswaan']);
        $kemahasiswaan->givePermissionTo(['manage events', 'approve events', 'view reports']);

        $kaprodi = Role::firstOrCreate(['name' => 'kaprodi']);
        $kaprodi->givePermissionTo(['approve events', 'view reports']);

        $dosen = Role::firstOrCreate(['name' => 'dosen']);
        $dosen->givePermissionTo(['create events', 'manage events']);

        $peserta = Role::firstOrCreate(['name' => 'peserta']);
        $peserta->givePermissionTo(['register events']);
    }
}
