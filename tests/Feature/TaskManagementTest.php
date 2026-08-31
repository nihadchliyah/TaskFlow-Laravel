<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_tasks_page(): void
    {
        $response = $this->get('/tasks');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_a_task(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', [
            'title' => 'Faire les courses',
            'description' => 'Acheter du lait et du pain',
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Faire les courses',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_user_cannot_edit_another_users_task(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($intruder)->put(route('tasks.update', $task), [
            'title' => 'Titre modifié par intrus',
            'category_id' => $category->id,
        ]);

        $response->assertForbidden();
    }
}
