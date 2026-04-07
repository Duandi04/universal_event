<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::firstOrCreate(['name' => 'mahasiswa']);
    }

    /**
     * Test mahasiswa can view their certificates.
     */
    public function test_mahasiswa_can_view_certificate_list(): void
    {
        $mahasiswa = User::factory()->create();
        $mahasiswa->assignRole('mahasiswa');

        $response = $this->actingAs($mahasiswa)
                         ->get(route('certificates.my-certificates'));

        $response.assertStatus(200);
    }

    /**
     * Test public can verify certificate with valid slug.
     */
    public function test_public_can_verify_valid_certificate(): void
    {
        $event = Event::factory()->create(['title' => 'Event A']);
        $user = User::factory()->create(['name' => 'John Doe']);
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'ATTENDED'
        ]);

        $certificate = Certificate::create([
            'registration_id' => $registration->id,
            'certificate_number' => 'CERT-001',
            'verify_slug' => 'valid-slug-123',
            'file_path' => 'certs/001.pdf',
            'issued_at' => now(),
        ]);

        $response = $this->get(route('certificates.verify', 'valid-slug-123'));

        $response.assertStatus(200);
        $response.assertSee('John Doe');
        $response.assertSee('Event A');
        $response.assertSee('CERT-001');
    }

    /**
     * Test verification with invalid slug.
     */
    public function test_public_gets_not_found_for_invalid_certificate(): void
    {
        $response = $this->get(route('certificates.verify', 'invalid-slug'));

        $response.assertStatus(404);
    }
}
