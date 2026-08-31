<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'done' => fake()->boolean(30),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+2 months'),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
        ];
    }
}
