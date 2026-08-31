<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoUser = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@taskflow.test',
        ]);

        $categories = collect(['Travail', 'Personnel', 'Courses', 'Santé', 'Études'])
            ->map(fn (string $name) => Category::factory()->create(['name' => $name]));

        Task::factory()
            ->count(15)
            ->recycle($categories)
            ->create(['user_id' => $demoUser->id]);
    }
}
