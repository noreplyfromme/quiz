<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuizSession;
use App\Models\UserAnswer;
use App\Services\QuestionGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    protected $questionGenerator;

    public function __construct(QuestionGeneratorService $questionGenerator)
    {
        $this->questionGenerator = $questionGenerator;
    }

    /**
     * Display quiz start page with configuration options.
     */
    public function start()
    {
        $categories = Category::active()->get();
        return view('quiz.start', compact('categories'));
    }

    /**
     * Initialize a new quiz session.
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'difficulty_level' => 'nullable|in:easy,medium,hard',
            'total_questions' => 'required|integer|min:1|max:1000',
        ]);

        // Create quiz session
        $session = QuizSession::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'difficulty_level' => $request->difficulty_level,
            'total_questions' => $request->total_questions,
            'started_at' => now(),
        ]);

        // Store session ID in session
        session(['quiz_session_id' => $session->id]);

        return redirect()->route('quiz.question');
    }

    /**
     * Display current question.
     */
    public function question()
    {
        $sessionId = session('quiz_session_id');
        
        if (!$sessionId) {
            return redirect()->route('quiz.start')->with('error', 'No active quiz session found.');
        }

        $quizSession = QuizSession::findOrFail($sessionId);

        // Check if quiz is already completed
        if ($quizSession->isCompleted()) {
            return redirect()->route('quiz.end');
        }

        // Check if we've reached the total questions
        if ($quizSession->current_question_number > $quizSession->total_questions) {
            return redirect()->route('quiz.end');
        }

        // Get a random question based on filters
        $query = Question::active();

        if ($quizSession->category_id) {
            $query->where('category_id', $quizSession->category_id);
        } else {
            // In mixed mode (no category selected), exclude "exclusive" categories (e.g., Nepal)
            $exclusiveCategoryIds = Category::where('is_exclusive', true)->pluck('id');
            $query->whereNotIn('category_id', $exclusiveCategoryIds);
        }

        // Try strict difficulty first if set
        if ($quizSession->difficulty_level) {
            $query->where('difficulty_level', $quizSession->difficulty_level);
        }

        // Get questions not already answered in this session
        $answeredQuestionIds = $quizSession->userAnswers()->whereNotNull('question_id')->pluck('question_id');
        $query->whereNotIn('id', $answeredQuestionIds);

        $question = $query->inRandomOrder()->first();

        // If no strictly matching question found, and we have a specific category, relax difficulty
        // This solves the issue where "Hard" returns only 1 question even if user wanted 10
        if (!$question && $quizSession->difficulty_level && $quizSession->category_id) {
            $relaxedQuery = Question::active()
                ->where('category_id', $quizSession->category_id)
                ->whereNotIn('id', $answeredQuestionIds);
            
            $question = $relaxedQuery->inRandomOrder()->first();
        }

        // If no database question found
        if (!$question) {
            // Check if we can use the generator fallback
            // Only use fallback if:
            // 1. No specific category is selected (Mixed mode)
            // 2. OR the selected category is "Mathematics"
            
            $canUseFallback = false;
            if (!$quizSession->category_id) {
                $canUseFallback = true;
            } else {
                $category = Category::find($quizSession->category_id);
                if ($category && $category->name === 'Mathematics') {
                    $canUseFallback = true;
                }
            }

            if ($canUseFallback) {
                // Generate question matching the session difficulty
                $difficulty = $quizSession->difficulty_level ?? 'medium';
                $generatedData = $this->questionGenerator->generateQuestion($difficulty);
                
                $questionData = [
                    'question_id' => null,
                    'question_text' => $generatedData['question_text'],
                    'option_a' => $generatedData['option_a'],
                    'option_b' => $generatedData['option_b'],
                    'option_c' => $generatedData['option_c'],
                    'option_d' => $generatedData['option_d'],
                    'correct_answer' => $generatedData['correct_answer'],
                ];
            } else {
                // If we can't use fallback (e.g., ran out of Science questions), end the quiz
                $quizSession->total_questions = $quizSession->current_question_number - 1;
                $quizSession->save(); // Save the new total
                $quizSession->complete();
                
                // Update user's total score if logged in
                if ($quizSession->user_id) {
                    $user = $quizSession->user;
                    $user->total_score += $quizSession->correct_answers;
                    $user->save();
                }

                return redirect()->route('quiz.end');
            }
        } else {
            $questionData = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'option_a' => $question->option_a,
                'option_b' => $question->option_b,
                'option_c' => $question->option_c,
                'option_d' => $question->option_d,
                'correct_answer' => $question->correct_answer,
            ];
        }

        // Determine time limit based on difficulty
        $timeLimit = match ($quizSession->difficulty_level) {
            'hard' => 7,
            'medium' => 9,
            'easy' => 13,
            default => 30,
        };

        return view('quiz.question', [
            'quizSession' => $quizSession,
            'questionData' => $questionData,
            'currentQuestionNumber' => $quizSession->current_question_number,
            'totalQuestions' => $quizSession->total_questions,
            'timeLimit' => $timeLimit,
        ]);
    }

    /**
     * Process answer submission.
     */
    public function answer(Request $request)
    {
        $request->validate([
            'user_answer' => 'nullable|in:A,B,C,D',
            'question_id' => 'nullable|exists:questions,id',
            'question_text' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'time_taken' => 'required|integer|min:0|max:30',
        ]);

        $sessionId = session('quiz_session_id');
        
        if (!$sessionId) {
            return response()->json(['error' => 'No active quiz session'], 400);
        }

        $quizSession = QuizSession::findOrFail($sessionId);

        // Determine if answer is correct
        $isCorrect = $request->user_answer === $request->correct_answer;

        // Save user answer
        UserAnswer::create([
            'quiz_session_id' => $quizSession->id,
            'question_id' => $request->question_id,
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
            'user_answer' => $request->user_answer,
            'is_correct' => $isCorrect,
            'time_taken' => $request->time_taken,
            'answered_at' => now(),
        ]);

        // Update quiz session
        $quizSession->current_question_number++;
        $quizSession->save();

        // Check if quiz is complete
        if ($quizSession->current_question_number > $quizSession->total_questions) {
            $quizSession->complete();
            
            // Update user's total score if logged in
            if ($quizSession->user_id) {
                $user = $quizSession->user;
                $user->total_score += $quizSession->correct_answers;
                $user->save();
            }

            return response()->json([
                'completed' => true,
                'redirect' => route('quiz.end'),
            ]);
        }

        return response()->json([
            'completed' => false,
            'redirect' => route('quiz.question'),
        ]);
    }

    /**
     * Display quiz results.
     */
    public function end()
    {
        $sessionId = session('quiz_session_id');
        
        if (!$sessionId) {
            return redirect()->route('quiz.start')->with('error', 'No quiz session found.');
        }

        $quizSession = QuizSession::with('userAnswers')->findOrFail($sessionId);

        // Clear session
        session()->forget('quiz_session_id');

        return view('quiz.end', compact('quizSession'));
    }

    /**
     * Display leaderboard.
     */
    public function leaderboard(Request $request)
    {
        $query = QuizSession::with('user', 'category')
            ->whereNotNull('completed_at')
            ->orderBy('score_percentage', 'desc')
            ->orderBy('correct_answers', 'desc');

        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by difficulty if provided
        if ($request->has('difficulty_level') && $request->difficulty_level) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        $sessions = $query->limit(100)->get();
        $categories = Category::active()->get();

        return view('quiz.leaderboard', compact('sessions', 'categories'));
    }
}
