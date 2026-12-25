<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_unavailable(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeder_creates_one_admin_who_can_sign_in(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'test-password']);
        $this->seed();
        $this->seed();

        $admin = User::sole();
        $this->assertTrue($admin->hasRole('admin', 'web'));
        $this->post('/login', config('admin'))->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->get('/dashboard')->assertOk();
    }

    public function test_seeder_rejects_an_empty_password(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => '']);
        $this->expectException(RuntimeException::class);
        $this->seed(AdminSeeder::class);
    }

    public function test_seeder_does_not_promote_an_existing_user(): void
    {
        $user = User::factory()->create();
        config(['admin.email' => $user->email, 'admin.password' => 'test-password']);
        $this->expectException(RuntimeException::class);
        $this->seed(AdminSeeder::class);
    }
}
