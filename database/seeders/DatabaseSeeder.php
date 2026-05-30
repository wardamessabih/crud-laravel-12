<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $categories = Category::factory(5)->create();

        $tags = Tag::factory(10)->create();

        Post::factory(20)
            ->create(['user_id' => $user->id])
            ->each(function (Post $post) use ($categories, $tags) {
                $post->categories()->attach(
                    $categories->random(rand(1, 3))->pluck('id')->toArray()
                );
                $post->tags()->attach(
                    $tags->random(rand(2, 5))->pluck('id')->toArray()
                );
            });
    }
}
