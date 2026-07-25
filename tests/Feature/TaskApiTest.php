<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Database\Seeders\DatabaseSeeder;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_task()
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/tasks', [
            'title' => 'Laravel Assessment',
            'description' => 'Complete task',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => now()->addDays(5)->toDateString(),
            'assigned_to' => $admin->id,
            'created_by' => $admin->id,
        ]);

        $response->assertStatus(201);
    }
}