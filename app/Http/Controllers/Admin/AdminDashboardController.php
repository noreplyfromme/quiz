<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizSession;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_questions' => Question::count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_sessions' => QuizSession::count(),
            'completed_sessions' => QuizSession::whereNotNull('completed_at')->count(),
            'active_sessions' => QuizSession::whereNull('completed_at')->count(),
        ];

        $recentSessions = QuizSession::with('user', 'category')
            ->latest()
            ->limit(10)
            ->get();

        $topScorers = User::where('role', 'user')
            ->orderBy('total_score', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSessions', 'topScorers'));
    }

    /**
     * Display detailed analytics.
     */
    public function analytics()
    {
        // Questions by category
        $questionsByCategory = Category::withCount('questions')->get();

        // Sessions by difficulty
        $sessionsByDifficulty = QuizSession::selectRaw('difficulty_level, count(*) as count')
            ->whereNotNull('completed_at')
            ->groupBy('difficulty_level')
            ->get();

        // Average scores by category
        $avgScoresByCategory = QuizSession::selectRaw('category_id, AVG(score_percentage) as avg_score')
            ->whereNotNull('completed_at')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        return view('admin.analytics', compact(
            'questionsByCategory',
            'sessionsByDifficulty',
            'avgScoresByCategory'
        ));
    }

    /**
     * Reset leaderboard history.
     */
    public function resetLeaderboard()
    {
        // Delete all user answers and sessions
        \App\Models\UserAnswer::truncate();
        
        // Disable foreign key checks to truncate sessions (if needed, or just delete)
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        QuizSession::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Reset user scores
        User::where('role', 'user')->update(['total_score' => 0]);

        return redirect()->back()->with('success', 'Leaderboard and history have been reset successfully.');
    }
}
