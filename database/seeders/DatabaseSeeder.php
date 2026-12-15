<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('Test@123'),
            'role' => 'admin'
        ]);

        $users = User::factory(2)->create();

        $projects = Project::factory(5)
            ->recycle($users->concat([$admin]))
            ->create();

        $tags = Tag::factory(6)->create();

        $tasks = Task::factory(30)->recycle($projects)->recycle($users->concat([$admin]))->create();

        foreach ($tasks as $task) {
            $task->tags()->attach($tags->random(rand(1, 3)));
        }
    }
}
