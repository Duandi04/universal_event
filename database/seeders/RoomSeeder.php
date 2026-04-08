<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['name' => 'Grand Auditorium UVERS', 'location' => 'Lantai 1, Gedung A', 'capacity' => 500, 'code' => 'AUD-01'],
            ['name' => 'Lab Komputer 1', 'location' => 'Lantai 2, Gedung B', 'capacity' => 40, 'code' => 'LAB-01'],
            ['name' => 'Lab Komputer 2', 'location' => 'Lantai 2, Gedung B', 'capacity' => 40, 'code' => 'LAB-02'],
            ['name' => 'Ruang Seminar 1', 'location' => 'Lantai 3, Gedung C', 'capacity' => 100, 'code' => 'SEM-01'],
            ['name' => 'Ruang Seminar 2', 'location' => 'Lantai 3, Gedung C', 'capacity' => 80, 'code' => 'SEM-02'],
            ['name' => 'Lapangan Olahraga', 'location' => 'Area Outdoor', 'capacity' => 1000, 'code' => 'FLD-01'],
            ['name' => 'Perpustakaan Lt. 2', 'location' => 'Gedung Perpustakaan', 'capacity' => 50, 'code' => 'LIB-01'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['name' => $room['name']], $room);
        }
    }
}
