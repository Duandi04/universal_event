<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\EventDetail;
use App\Models\EventTarget;
use App\Models\EventRegistration;
use App\Models\EventAttendance;
use App\Models\User;
use App\Models\Room;
use App\Models\AuditLog;
use App\Models\ProgramStudi;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::role('dosen')->first();
        $admin = User::role('super-admin')->first();
        $rooms = Room::all();
        $peserta = User::role('peserta')->get();

        if (!$dosen || $rooms->isEmpty()) {
            return;
        }

        $eventData = [
            [
                'title' => 'Workshop UI/UX Design with Figma',
                'category' => 'Workshop',
                'status' => 'PUBLISHED',
                'start' => Carbon::now()->addDays(5),
                'participants' => 15
            ],
            [
                'title' => 'Seminar Nasional Kecerdasan Buatan',
                'category' => 'Seminar',
                'status' => 'PUBLISHED',
                'start' => Carbon::now()->addDays(10),
                'participants' => 25
            ],
            [
                'title' => 'Competition: UVERS Code Challenge 2026',
                'category' => 'Competition',
                'status' => 'SUBMITTED',
                'start' => Carbon::now()->addDays(20),
                'participants' => 0
            ],
            [
                'title' => 'Talkshow: Masa Depan Blockchain',
                'category' => 'Talkshow',
                'status' => 'COMPLETED',
                'start' => Carbon::now()->subDays(5),
                'participants' => 20
            ],
            [
                'title' => 'Workshop Laravel Enterprise',
                'category' => 'Workshop',
                'status' => 'DRAFT',
                'start' => Carbon::now()->addDays(30),
                'participants' => 0
            ],
        ];

        foreach ($eventData as $data) {
            $room = $rooms->random();
            
            $event = Event::create([
                'organizer_id' => $dosen->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . rand(1000, 9999),
                'description' => "Ini adalah deskripsi untuk {$data['title']}. Kegiatan ini bertujuan untuk meningkatkan kompetensi mahasiswa dalam bidang {$data['category']} dan memberikan wawasan praktis dari para ahli di industri.",
                'category' => $data['category'],
                'level' => 'Internal',
                'status' => $data['status'],
                'thumbnail' => null,
            ]);

            EventDetail::create([
                'event_id' => $event->id,
                'start_date' => $data['start'],
                'end_date' => (clone $data['start'])->addHours(4),
                'room_id' => $room->id,
                'location' => $room->location,
                'cost' => $data['category'] === 'Workshop' ? 50000 : 0,
                'quota' => $room->capacity,
                'registration_deadline' => (clone $data['start'])->subDays(2),
            ]);

            // Add some targets for TI
            $prodiTI = ProgramStudi::where('code', 'TI')->first();
            if ($prodiTI) {
                EventTarget::create([
                    'event_id' => $event->id,
                    'targetable_type' => ProgramStudi::class,
                    'targetable_id' => $prodiTI->id,
                ]);
            }

            // Add Audit Log
            AuditLog::create([
                'user_id' => $admin->id ?? $dosen->id,
                'event_id' => $event->id,
                'action' => 'CREATE_EVENT',
                'notes' => "Event '{$event->title}' berhasil dibuat via seeder.",
                'ip_address' => '127.0.0.1'
            ]);

            // Seed participants and attendance if needed
            if ($data['participants'] > 0) {
                $this->seedParticipants($event, $peserta->shuffle()->take($data['participants']), $data['status'], $admin ?? $dosen);
            }
        }
    }

    private function seedParticipants($event, $users, $status, $verifier)
    {
        foreach ($users as $user) {
            $reg = EventRegistration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'registration_number' => 'REG/' . date('Y') . '/' . Str::slug($event->category) . '/' . rand(1000, 9999),
                'status' => 'CONFIRMED',
                'registered_at' => Carbon::now()->subDays(7),
            ]);

            // If completed, add attendance
            if ($status === 'COMPLETED') {
                EventAttendance::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'check_in_at' => $event->detail->start_date->addMinutes(rand(5, 30)),
                    'verified_by' => $verifier->id,
                    'verification_method' => 'Seeder'
                ]);
            }
        }
    }
}
