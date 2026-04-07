<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\EventDetail;
use App\Models\EventTarget;
use App\Models\User;
use App\Models\ProgramStudi;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::role('dosen')->first();
        $ti = ProgramStudi::where('code', 'TI')->first();

        // Scenario A: Event Khusus TI Semester 8
        $eventA = Event::create([
            'organizer_id' => $dosen->id,
            'title' => 'Workshop Skripsi Jitu Teknik Informatika',
            'slug' => Str::slug('Workshop Skripsi Jitu Teknik Informatika'),
            'description' => 'Persiapan akhir bagi mahasiswa TI semester 8 untuk menyelesaikan skripsi tepat waktu.',
            'category' => 'Workshop',
            'level' => 'Internal',
            'status' => 'PUBLISHED',
        ]);

        EventDetail::create([
            'event_id' => $eventA->id,
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(7)->addHours(4),
            'location' => 'Laboratorium Komputer Ruang 402',
            'speakers' => ['Prof. Dr. Andi Budiman', 'Ir. Budi Santoso, M.Kom'],
            'cost' => 0,
            'quota' => 50,
            'registration_deadline' => now()->addDays(5),
        ]);

        EventTarget::create([
            'event_id' => $eventA->id,
            'targetable_type' => 'App\Models\ProgramStudi',
            'targetable_id' => $ti->id,
            'extra' => ['semester' => [8], 'angkatan' => ['2020']]
        ]);

        // General Event
        $eventB = Event::create([
            'organizer_id' => $dosen->id,
            'title' => 'Universal Career Expo 2026',
            'slug' => Str::slug('Universal Career Expo 2026'),
            'description' => 'Kegiatan bursa kerja tahunan Universitas Universal yang menghadirkan 30+ perusahaan nasional.',
            'category' => 'Expo',
            'level' => 'Internal',
            'status' => 'PUBLISHED',
        ]);

        EventDetail::create([
            'event_id' => $eventB->id,
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(15),
            'location' => 'Main Hall & Atrium Kampus A',
            'speakers' => ['HRD Google Indonesia', 'HRD Tokopedia'],
            'cost' => 20000,
            'quota' => 500,
            'registration_deadline' => now()->addDays(12),
        ]);

        // Seed 20 more random events
        for ($i = 3; $i <= 30; $i++) {
            $e = Event::create([
                'organizer_id' => $dosen->id,
                'title' => 'Event Ke-' . $i . ' Universitas Universal',
                'slug' => Str::slug('Event Ke-' . $i . ' Universitas Universal'),
                'description' => 'Deskripsi untuk event ke-' . $i,
                'category' => collect(['Seminar', 'Workshop', 'Competition', 'Festival'])->random(),
                'level' => collect(['Internal', 'Regional', 'National'])->random(),
                'status' => collect(['DRAFT', 'PUBLISHED', 'COMPLETED'])->random(),
            ]);

            EventDetail::create([
                'event_id' => $e->id,
                'start_date' => now()->addDays(rand(-30, 30)),
                'end_date' => now()->addDays(rand(-30, 30))->addHours(2),
                'location' => 'Ruang Teater ' . rand(1, 10),
                'speakers' => ['Pembicara A', 'Pembicara B'],
                'cost' => rand(0, 1) ? 0 : 50000,
                'quota' => rand(50, 200),
                'registration_deadline' => now()->addDays(rand(-35, 25)),
            ]);
        }
    }
}
