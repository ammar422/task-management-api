<?php

namespace Modules\Tasks\Tests\Feature;

use Tests\TestCase;
use Modules\Users\Models\User;
use Modules\Tasks\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TaskNotification;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'user']);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_user_can_create_task(): void
    {
        Notification::fake();

        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/v1/user/tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
            'description' => 'Test Description',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
            'priority' => 'high'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'type',
                'message',
                'data' => ['id', 'title', 'description', 'status', 'priority']
            ]);

        Notification::assertSentTo(
            $this->user,
            TaskNotification::class
        );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'user_id' => $this->user->id
        ]);
    }

    public function test_user_can_view_their_tasks(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);
        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/user/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'title', 'description', 'status']
                ],
                'meta'
            ]);
    }

    public function test_user_can_mark_task_as_done(): void
    {
        Notification::fake();

        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'in_progress'
        ]);

        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->patchJson("/api/v1/user/tasks/{$task->id}/done");
        // dd($task,$response);
        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'done'
        ]);

        Notification::assertSentTo(
            $this->user,
            TaskNotification::class
        );
    }

    public function test_user_cannot_access_other_users_tasks(): void
    {
        $otherUser = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $otherUser->id]);

        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson("/api/v1/user/tasks/{$task->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_view_all_tasks(): void
    {
        Task::factory()->count(3)->create(['user_id' => $this->user->id]);
        Task::factory()->count(2)->create(['user_id' => $this->admin->id]);

        $token = auth('api')->login($this->admin);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/admin/tasks');

        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(5, $data['data']);
    }

    public function test_task_filtering_by_status(): void
    {
        Task::factory()->create(['user_id' => $this->user->id, 'status' => 'pending']);
        Task::factory()->create(['user_id' => $this->user->id, 'status' => 'done']);

        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/user/tasks?status=done');

        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(1, $data['data']);
        $this->assertEquals('done', $data['data'][0]['status']);
    }

    public function test_task_search_functionality(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Important Meeting',
            'description' => 'Discuss project requirements'
        ]);

        Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Gym Session',
            'description' => 'Workout routine'
        ]);

        $token = auth('api')->login($this->user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/v1/user/tasks?search=Meeting');

        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(1, $data['data']);
        $this->assertEquals('Important Meeting', $data['data'][0]['title']);
    }
}
