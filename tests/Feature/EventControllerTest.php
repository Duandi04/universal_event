<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup roles if not exists
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'dosen']);
    }

    /**
     * Test admin can access event manage page.
     */
    public function test_admin_can_access_event_index(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('events.index'));

        $response.assertStatus(200);
    }

    /**
     * Test dosen can create event.
     */
    public function test_dosen_can_create_event(): void
    {
        $dosen = User::factory()->create();
        $dosen->assignRole('dosen');

        $event_data = [
            'title' => 'New Dosen Event',
            'description' => 'Description here',
            'category' => 'Seminar',
            'level' => 'Nasional',
            'status' => 'DRAFT',
            'start_date' => now()->addDays(7)->format('Y-m-d H:i'),
            'end_date' => now()->addDays(7)->addHours(2)->format('Y-m-d H:i'),
            'registration_deadline' => now()->addDays(5)->format('Y-m-d H:i'),
            'location' => 'Online',
            'quota' => 50,
            'cost' => 0,
        ];

        $response = $this->actingAs($dosen)->post(route('events.store'), $event_data);

        $response.assertStatus(302); // Redirect back to index
        $this->assertDatabaseHas('events', ['title' => 'New Dosen Event']);
    }

    /**
     * Test unauthorized user cannot access event manage page.
     */
    public function test_unauthorized_user_cannot_access_event_index(): void
    {
        $user = User::factory()->create(); // No role

        $response = $this->actingAs($user)->get(route('events.index'));

        $response.assertStatus(403);
    }
}
