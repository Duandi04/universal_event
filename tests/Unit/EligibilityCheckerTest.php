<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\EventTarget;
use App\Models\MahasiswaProfile;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Services\EligibilityCheckerService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EligibilityCheckerTest extends TestCase
{
    use RefreshDatabase;

    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EligibilityCheckerService();
    }

    public function test_no_target_allows_anyone()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(); // Assumes factory exists

        $result = $this->service->check($user, $event);

        $this->assertTrue($result['eligible']);
    }

    public function test_target_requires_student_profile()
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        
        EventTarget::create([
            'event_id' => $event->id,
            'targetable_type' => Fakultas::class,
            'targetable_id' => 1
        ]);

        $result = $this->service->check($user, $event);

        $this->assertFalse($result['eligible']);
        $this->assertEquals('Hanya mahasiswa dengan profil lengkap yang dapat mendaftar.', $result['message']);
    }
}
