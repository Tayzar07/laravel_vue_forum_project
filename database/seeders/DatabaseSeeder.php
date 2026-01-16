<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create specific categories
        $categories = [
            'General Discussion',
            'Programming',
            'Design',
            'Help & Support'
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'slug' => str()->slug($category),
                'description' => 'this is category description'
            ]);
        }

        // Create specific tags
        $tags = [
            'vue',
            'javascript',
            'webdev',
            'coding',
            'design',
            'html'
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => str()->slug($tag)
            ]);
        }

        Thread::factory(50)
        ->has(Comment::factory()->count(3))
        ->create([
            'category_id' => fn() => rand(1, 5)
        ]);
    }
}
