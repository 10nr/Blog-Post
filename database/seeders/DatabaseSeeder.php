<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a specific test user for easy login
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. Create categories for mapped posts
        Category::factory()->count(5)->create();

        // 3. Generate 50 posts using your PostFactory and assign them to the test user
        Post::factory()->count(50)->for($testUser)->create();
    }
}
