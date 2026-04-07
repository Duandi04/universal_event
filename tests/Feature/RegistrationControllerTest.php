<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventDetail;
use App\Models\User;
use App\Models\MahasiswaProfile;
use App\Models\EventRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::firstOrCreate(['name' => 'peserta']);
        Role::firstOrCreate(['name' => 'admin-kemahasiswaan']);
    }

    /**
     * Test peserta can register for a free event.
     */
    public function test_peserta_can_register_for_free_event(): void
    {
        $peserta = User::factory()->create();
        $peserta->assignRole('peserta');
        
        MahasiswaProfile::create([
            'user_id' => $peserta->id,
            'nim' => '123456789',
            'semester' => 2,
            'angkatan' => 2025,
            'fakultas_id' => 1, // Assume exists or factory
            'prodi_id' => 1,
        ]);

        $event = Event::factory()->create(['status' => 'PUBLISHED']);
        EventDetail::create([
            'event_id' => $event->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(2),
            'registration_deadline' => now()->addDays(3),
            'location' => 'Digital Hall',
            'quota' => 100,
            'cost' => 0,
        ]);

        $response = $this->actingAs($peserta)
                         ->post(route('registrations.register', $event->id));

        $response->assertStatus(302);
        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $peserta->id,
            'event_id' => $event->id,
            'status' => 'REGISTERED' // This might be REGISTERED or CONFIRMED depending on logic
        ]);
    }

    /**
     * Test registration for a paid event sets status to PENDING_PAYMENT.
     */
    public function test_paid_event_registration_sets_pending_payment(): void
    {
        $peserta = User::factory()->create();
        $peserta->assignRole('peserta');
        
        $event = Event::factory()->create(['status' => 'PUBLISHED']);
        EventDetail::create([
            'event_id' => $event->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(2),
            'registration_deadline' => now()->addDays(3),
            'location' => 'Digital Hall',
            'quota' => 10,
            'cost' => 50000,
        ]);

        $response = $this->actingAs($peserta)
                         ->post(route('registrations.register', $event->id));

        $response->assertStatus(302);
        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $peserta->id,
            'event_id' => $event->id,
            'status' => 'PENDING_PAYMENT'
        ]);
    }

    /**
     * Test event conflict warning.
     */
    public function test_registration_with_conflicting_event_shows_warning(): void
    {
        $peserta = User::factory()->create();
        $peserta->assignRole('peserta');
        
        $startTime = Carbon::now()->addDays(10);
        $endTime = (clone $startTime)->addHours(2);

        // First event
        $event1 = Event::factory()->create(['status' => 'PUBLISHED', 'title' => 'Event Pertama']);
        EventDetail::create([
            'event_id' => $event1->id,
            'start_date' => $startTime,
            'end_date' => $endTime,
            'registration_deadline' => $startTime->subDay(),
            'location' => 'Hall A',
            'quota' => 100,
            'cost' => 0,
        ]);

        // Register for first event
        EventRegistration::create([
            'user_id' => $peserta->id,
            'event_id' => $event1->id,
            'status' => 'REGISTERED',
            'registration_date' => now(),
        ]);

        // Second event (Conflicting time)
        $event2 = Event::factory()->create(['status' => 'PUBLISHED', 'title' => 'Event Kedua']);
        EventDetail::create([
            'event_id' => $event2->id,
            'start_date' => $startTime->addMinutes(30), // Overlap
            'end_date' => $endTime->addMinutes(30),
            'registration_deadline' => $startTime->subDay(),
            'location' => 'Hall B',
            'quota' => 100,
            'cost' => 0,
        ]);

        $response = $this->actingAs($peserta)
                         ->post(route('registrations.register', $event2->id));

        $response->assertStatus(302);
        $response->assertSessionHas('warning');
        $this->assertStringContainsString('Hati-hati: Anda sudah terdaftar di event "Event Pertama"', session('warning'));
    }
}
