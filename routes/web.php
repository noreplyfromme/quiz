<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuestionController;
use App\Http\Controllers\Admin\AdminCategoryController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return redirect()->route('quiz.start');
});

// Quiz routes (accessible to all)
Route::prefix('quiz')->name('quiz.')->group(function () {
    Route::get('/start', [QuizController::class, 'start'])->name('start');
    Route::post('/initiate', [QuizController::class, 'initiate'])->name('initiate');
    Route::get('/question', [QuizController::class, 'question'])->name('question');
    Route::post('/answer', [QuizController::class, 'answer'])->name('answer');
    Route::get('/end', [QuizController::class, 'end'])->name('end');
    Route::get('/leaderboard', [QuizController::class, 'leaderboard'])->name('leaderboard');
});

// Admin routes (protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->name('analytics');
    
    // Questions management
    Route::resource('questions', AdminQuestionController::class);
    Route::get('/questions/bulk/upload', [AdminQuestionController::class, 'bulkUploadForm'])->name('questions.bulk.form');
    Route::post('/questions/bulk/upload', [AdminQuestionController::class, 'bulkUpload'])->name('questions.bulk.upload');
    Route::get('/questions/bulk/template', [AdminQuestionController::class, 'downloadTemplate'])->name('questions.bulk.template');
    
    // Categories management
    // Categories management
    Route::resource('categories', AdminCategoryController::class)->except(['show', 'create', 'edit']);

    // Reset Leaderboard
    Route::post('/leaderboard/reset', [AdminDashboardController::class, 'resetLeaderboard'])->name('leaderboard.reset');
});

// User dashboard (redirect to quiz start)
Route::get('/dashboard', function () {
    return redirect()->route('quiz.start');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
