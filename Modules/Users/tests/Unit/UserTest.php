<?php
// modules/Users/Tests/Feature/UserTest.php
namespace Modules\Users\Tests\Feature;

use Tests\TestCase;
use Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_create_user(): void
    {
        $token = auth('api')->login($this->admin);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/v1/admin/users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'user'
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'type',
                    'message',
                    'data' => ['id', 'name', 'email', 'role']
                ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'role' => 'user'
        ]);
    }

    public function test_admin_can_list_users(): void
    {
        User::factory()->count(3)->create(['role' => 'user']);
        $token = auth('api')->login($this->admin);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/admin/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => ['id', 'name', 'email', 'role']
                    ],
                    'meta'
                ]);
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $token = auth('api')->login($user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/admin/users');

        $response->assertStatus(403);
    }
}