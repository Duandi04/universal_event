<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'super-admin']);
        Role::create(['name' => 'admin-kemahasiswaan']);
        Role::create(['name' => 'peserta']);
        Role::create(['name' => 'dosen']);
    }

    /**
     * Test super admin can see all users.
     */
    public function test_super_admin_can_see_all_users(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super-admin');

        $peserta = User::factory()->create();
        $peserta->assignRole('peserta');

        $dosen = User::factory()->create();
        $dosen->assignRole('dosen');

        $response = $this->actingAs($superAdmin)
                         ->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertSee($peserta->name);
        $response->assertSee($dosen->name);
    }

    /**
     * Test kemahasiswaan can only see peserta.
     */
    public function test_kemahasiswaan_can_only_see_peserta(): void
    {
        $kema = User::factory()->create();
        $kema->assignRole('admin-kemahasiswaan');

        $peserta = User::factory()->create(['name' => 'Mahasiswa A']);
        $peserta->assignRole('peserta');

        $dosen = User::factory()->create(['name' => 'Dosen B']);
        $dosen->assignRole('dosen');

        $response = $this->actingAs($kema)
                         ->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertSee('Mahasiswa A');
        $response->assertDontSee('Dosen B');
    }

    /**
     * Test kemahasiswaan cannot edit a non-peserta user.
     */
    public function test_kemahasiswaan_cannot_edit_non_peserta(): void
    {
        $kema = User::factory()->create();
        $kema->assignRole('admin-kemahasiswaan');

        $dosen = User::factory()->create();
        $dosen->assignRole('dosen');

        $response = $this->actingAs($kema)
                         ->get(route('users.edit', $dosen->id));

        $response->assertStatus(403);
    }

    /**
     * Test kemahasiswaan can create a peserta.
     */
    public function test_kemahasiswaan_can_create_peserta(): void
    {
        $kema = User::factory()->create();
        $kema->assignRole('admin-kemahasiswaan');

        $userData = [
            'name' => 'New Student',
            'email' => 'newstudent@uvers.ac.id',
            'role' => 'peserta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($kema)
                         ->post(route('users.store'), $userData);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newstudent@uvers.ac.id']);
        
        $newUser = User::where('email', 'newstudent@uvers.ac.id')->first();
        $this->assertTrue($newUser->hasRole('peserta'));
    }

    /**
     * Test kemahasiswaan cannot create a non-peserta.
     */
    public function test_kemahasiswaan_cannot_create_non_peserta(): void
    {
        $kema = User::factory()->create();
        $kema->assignRole('admin-kemahasiswaan');

        $userData = [
            'name' => 'New Dosen',
            'email' => 'newdosen@uvers.ac.id',
            'role' => 'dosen',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($kema)
                         ->post(route('users.store'), $userData);

        $response->assertStatus(403);
    }
}
