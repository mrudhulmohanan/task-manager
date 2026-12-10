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
        $users = collect();

        $users->push(User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make("Test@1234"),
        ]));

        /* Creating 2 more users */
        User::factory(2)->create()->each(function ($user) use ($users) {
            $users->push($user);
        });

        $tags = Tag::factory(6)->create();

        $projects = collect();

        foreach (range(1, 5) as $i) {
            $projects->push(
                Project::factory()->create([
                    'user_id' => $users->random()->id,
                ])
            );
        }

        foreach (range(1, 30) as $i) {
            $task = Task::factory()->create([
                'project_id' => $projects->random()->id,
                'assigned_to' => $users->random()->id,
            ]);

            $randomTags = $tags->random(rand(1, 3));

            $task->tags()->sync($randomTags->pluck('id')->all());
        }
    }
}
