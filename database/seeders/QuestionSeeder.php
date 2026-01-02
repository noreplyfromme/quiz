<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questionsPath = database_path('data/questions');
        
        // Ensure directory exists
        if (!is_dir($questionsPath)) {
            return;
        }

        $files = glob($questionsPath . '/*.json');

        // Map filenames to category slugs
        $fileMap = [
            'math.json' => 'mathematics',
            'science.json' => 'science',
            'history.json' => 'history',
            'geography.json' => 'geography',
            'general.json' => 'general-knowledge',
            'nepal.json' => 'all-about-nepal',
            'nepal_history.json' => 'all-about-nepal',
            'nepal_geography.json' => 'all-about-nepal',
            'nepal_nature.json' => 'all-about-nepal',
            'nepal_politics.json' => 'all-about-nepal',
            'nepal_general.json' => 'all-about-nepal',
        ];

        foreach ($files as $file) {
            $filename = basename($file);
            $questions = json_decode(file_get_contents($file), true);
            
            // Determine category ID from filename if possible
            $categoryId = null;
            if (isset($fileMap[$filename])) {
                $categorySlug = $fileMap[$filename];
                $category = \App\Models\Category::where('slug', $categorySlug)->first();
                if ($category) {
                    $categoryId = $category->id;
                }
            }

            if ($questions) {
                foreach ($questions as $question) {
                    // Override category_id if we found a match, otherwise use what's in JSON (fallback)
                    if ($categoryId) {
                        $question['category_id'] = $categoryId;
                    }
                    Question::create($question);
                }
            }
        }
    }
}
