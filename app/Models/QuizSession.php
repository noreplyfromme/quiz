<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'difficulty_level',
        'total_questions',
        'correct_answers',
        'incorrect_answers',
        'score_percentage',
        'current_question_number',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score_percentage' => 'decimal:2',
    ];

    /**
     * Get the user that owns the quiz session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category for this quiz session.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all user answers for this quiz session.
     */
    public function userAnswers(): HasMany
    {
        return $this->hasMany(UserAnswer::class);
    }

    /**
     * Check if the quiz is completed.
     */
    public function isCompleted(): bool
    {
        return !is_null($this->completed_at);
    }

    /**
     * Calculate and update the score.
     */
    public function calculateScore(): void
    {
        $totalAnswered = $this->userAnswers()->count();
        $correctAnswers = $this->userAnswers()->where('is_correct', true)->count();
        
        $this->correct_answers = $correctAnswers;
        $this->incorrect_answers = $totalAnswered - $correctAnswers;
        $this->score_percentage = $totalAnswered > 0 
            ? round(($correctAnswers / $totalAnswered) * 100, 2) 
            : 0;
        
        $this->save();
    }

    /**
     * Mark the quiz as completed.
     */
    public function complete(): void
    {
        $this->completed_at = now();
        $this->calculateScore();
    }

    /**
     * Get the next question number.
     */
    public function getNextQuestionNumber(): int
    {
        return $this->current_question_number + 1;
    }

    /**
     * Check if there are more questions.
     */
    public function hasMoreQuestions(): bool
    {
        return $this->current_question_number <= $this->total_questions;
    }
}
