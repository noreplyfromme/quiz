<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    /**
     * Display a listing of questions.
     */
    public function index(Request $request)
    {
        $query = Question::with('category');

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by difficulty
        if ($request->has('difficulty_level') && $request->difficulty_level) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        $questions = $query->latest()->paginate(20);
        $categories = Category::all();

        return view('admin.questions.index', compact('questions', 'categories'));
    }

    /**
     * Show the form for creating a new question.
     */
    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.questions.create', compact('categories'));
    }

    /**
     * Store a newly created question.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'question_text' => 'required|string|max:1000',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'is_active' => 'boolean',
        ]);

        Question::create($validated);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question created successfully.');
    }

    /**
     * Show the form for editing a question.
     */
    public function edit(Question $question)
    {
        $categories = Category::active()->get();
        return view('admin.questions.edit', compact('question', 'categories'));
    }

    /**
     * Update the specified question.
     */
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'question_text' => 'required|string|max:1000',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'is_active' => 'boolean',
        ]);

        $question->update($validated);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question updated successfully.');
    }

    /**
     * Remove the specified question.
     */
    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question deleted successfully.');
    }

    /**
     * Show bulk upload form.
     */
    public function bulkUploadForm()
    {
        return view('admin.questions.bulk-upload');
    }

    /**
     * Handle bulk upload of questions.
     */
    public function bulkUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,zip,json|max:10240',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $imported = 0;
        $errors = [];

        if ($extension === 'zip') {
            $zip = new \ZipArchive;
            $res = $zip->open($file->getRealPath());

            if ($res === TRUE) {
                $extractPath = storage_path('app/temp/import_' . uniqid());
                if (!file_exists($extractPath)) {
                    mkdir($extractPath, 0777, true);
                }
                $zip->extractTo($extractPath);
                $zip->close();

                $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($extractPath));
                foreach ($files as $name => $obj) {
                    if (!$obj->isDir() && $obj->getExtension() === 'json') {
                        $jsonContent = file_get_contents($name);
                        $questionsData = json_decode($jsonContent, true);

                        if (is_array($questionsData)) {
                            // Determine Category
                            $filename = pathinfo($name, PATHINFO_FILENAME);
                            $categoryName = str_replace(['_', '-'], ' ', $filename);
                            
                            $category = Category::where('name', 'like', $categoryName)
                                ->orWhere('name', 'like', "%{$categoryName}%")
                                ->first();

                            foreach ($questionsData as $qData) {
                                try {
                                    $catId = $category ? $category->id : ($qData['category_id'] ?? null);

                                    if (!$catId) {
                                        $errors[] = "Category not found for file: $filename";
                                        continue;
                                    }

                                    Question::create([
                                        'category_id' => $catId,
                                        'question_text' => $qData['question_text'],
                                        'option_a' => $qData['option_a'],
                                        'option_b' => $qData['option_b'],
                                        'option_c' => $qData['option_c'],
                                        'option_d' => $qData['option_d'],
                                        'correct_answer' => strtoupper($qData['correct_answer']),
                                        'difficulty_level' => strtolower($qData['difficulty_level'] ?? 'medium'),
                                        'is_active' => true,
                                    ]);
                                    $imported++;
                                } catch (\Exception $e) {
                                    $errors[] = "Error in $filename: " . $e->getMessage();
                                }
                            }
                        }
                    }
                }
                \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            } else {
                return back()->withErrors(['file' => 'Could not open ZIP file.']);
            }
        } else {
            // CSV/TXT Fallback
            $handle = fopen($file->getRealPath(), 'r');
            fgetcsv($handle); // Skip header
            while (($row = fgetcsv($handle)) !== false) {
                try {
                    if (count($row) >= 8) {
                        Question::create([
                            'category_id' => $row[0],
                            'question_text' => $row[1],
                            'option_a' => $row[2],
                            'option_b' => $row[3],
                            'option_c' => $row[4],
                            'option_d' => $row[5],
                            'correct_answer' => strtoupper($row[6]),
                            'difficulty_level' => strtolower($row[7]),
                            'is_active' => true,
                        ]);
                        $imported++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Error row: " . implode(',', $row);
                }
            }
            fclose($handle);
        }

        $message = "Successfully imported {$imported} questions.";
        if (count($errors) > 0) {
            return redirect()->route('admin.questions.index')
                ->with('success', $message)
                ->with('error', 'Some errors occurred: ' . implode(', ', array_slice($errors, 0, 3)));
        }

        return redirect()->route('admin.questions.index')
            ->with('success', $message);
    }

    /**
     * Download sample CSV template.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="questions_template.csv"',
        ];

        $columns = ['category_id', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'difficulty_level'];
        $sample = ['1', 'What is 2 + 2?', '3', '4', '5', '6', 'B', 'easy'];

        $callback = function() use ($columns, $sample) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, $sample);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
