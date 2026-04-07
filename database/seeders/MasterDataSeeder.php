<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fakultas;
use App\Models\ProgramStudi;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $fakultas = [
            ['name' => 'Fakultas Teknik dan Ilmu Komputer', 'code' => 'FTIK'],
            ['name' => 'Fakultas Bisnis', 'code' => 'FB'],
            ['name' => 'Fakultas Humaniora', 'code' => 'FH'],
        ];

        foreach ($fakultas as $f) {
            $fModel = Fakultas::create($f);

            if ($f['code'] == 'FTIK') {
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Teknik Informatika', 'code' => 'TI']);
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Sistem Informasi', 'code' => 'SI']);
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Teknik Industri', 'code' => 'TIND']);
            } elseif ($f['code'] == 'FB') {
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Akuntansi', 'code' => 'AKT']);
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Manajemen', 'code' => 'MAN']);
            } elseif ($f['code'] == 'FH') {
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Sastra Inggris', 'code' => 'SING']);
                ProgramStudi::create(['fakultas_id' => $fModel->id, 'name' => 'Psikologi', 'code' => 'PSI']);
            }
        }
    }
}
