<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mathematics',
                'slug' => 'mathematics',
                'description' => 'Questions related to arithmetic, algebra, and general mathematics',
                'is_active' => true,
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Questions about physics, chemistry, biology, and general science',
                'is_active' => true,
            ],
            [
                'name' => 'History',
                'slug' => 'history',
                'description' => 'Questions about world history, events, and historical figures',
                'is_active' => true,
            ],
            [
                'name' => 'Geography',
                'slug' => 'geography',
                'description' => 'Questions about countries, capitals, landmarks, and geography',
                'is_active' => true,
            ],
            [
                'name' => 'General Knowledge',
                'slug' => 'general-knowledge',
                'description' => 'Test your general awareness.',
                'is_exclusive' => false,
            ],
            [
                'name' => 'All About Nepal',
                'slug' => 'all-about-nepal',
                'description' => 'History, Geography, Kings, Nature, and Facts about Nepal.',
                'is_exclusive' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
