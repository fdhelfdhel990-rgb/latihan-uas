<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UasPracticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_tasks_route(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/tasks');

        $response->assertStatus(200);
    }

    public function test_non_owner_is_forbidden_from_modifying_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $task = Task::create([
            'user_id' => $owner->id,
            'title' => 'Tugas Rahasia',
            'description' => 'Hanya pemilik yang boleh menghapus',
            'is_completed' => false,
        ]);

        $response = $this->actingAs($otherUser)->delete("/tasks/{$task->id}");

        $response->assertForbidden();
    }

    public function test_user_can_store_task_with_long_title(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', [
            'title' => 'Belajar Laravel 13 Untuk Persiapan UAS',
            'description' => 'Membuat aplikasi Todo sederhana',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Belajar Laravel 13 Untuk Persiapan UAS',
        ]);
    }

    public function test_tasks_index_view_renders_normal_form_with_csrf_and_title_input(): void
    {
        $user = User::factory()->create();

        $view = $this->actingAs($user)
            ->withViewErrors([])
            ->view('tasks.index', ['tasks' => collect()]);

        $view->assertSee('name="_token"', false);
        $view->assertSee('name="title"', false);
    }
}
