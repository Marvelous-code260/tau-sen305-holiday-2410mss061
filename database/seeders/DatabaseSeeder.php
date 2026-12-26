<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(3)->create();
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);
        $users->push($demo);

        $categories = collect(['Technology', 'Campus Life', 'Sports', 'Education'])
            ->map(fn ($name) => Category::factory()->create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]));

        for ($i = 0; $i < 15; $i++) {
            $post = Post::factory()->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            Comment::factory(2)->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        }

        Post::factory()->create([
            'user_id' => $demo->id,
            'category_id' => $categories->first()->id,
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
