@extends('layouts.app')

@section('title', 'Quiz Results')

@section('content')
    <div class="max-w-4xl mx-auto px-4">
        <!-- Results Card -->
        <div
            class="bg-white/80 dark:bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200 dark:border-white/20 transition-all duration-500">
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold text-gray-900 dark:text-white mb-2">🎉 Quiz Completed!</h1>
                <p class="text-gray-600 dark:text-white/80 text-lg">Here are your results</p>
            </div>

            <!-- Score Display -->
            <div class="bg-gradient-to-r from-purple-500/30 to-pink-500/30 rounded-xl p-8 mb-8">
                <div class="text-center">
                    <div class="text-7xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ number_format($quizSession->score_percentage, 1) }}%
                    </div>
                    <div class="text-gray-700 dark:text-white/80 text-xl">Your Score</div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-50 dark:bg-white/10 rounded-xl p-6 text-center shadow-sm dark:shadow-none">
                    <div class="text-4xl font-bold text-green-500 dark:text-green-400 mb-2">
                        {{ $quizSession->correct_answers }}
                    </div>
                    <div class="text-gray-600 dark:text-white/80">Correct Answers</div>
                </div>

                <div class="bg-gray-50 dark:bg-white/10 rounded-xl p-6 text-center shadow-sm dark:shadow-none">
                    <div class="text-4xl font-bold text-red-500 dark:text-red-400 mb-2">
                        {{ $quizSession->incorrect_answers }}
                    </div>
                    <div class="text-gray-600 dark:text-white/80">Incorrect Answers</div>
                </div>

                <div class="bg-gray-50 dark:bg-white/10 rounded-xl p-6 text-center shadow-sm dark:shadow-none">
                    <div class="text-4xl font-bold text-blue-500 dark:text-blue-400 mb-2">
                        {{ $quizSession->total_questions }}
                    </div>
                    <div class="text-gray-600 dark:text-white/80">Total Questions</div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex justify-between text-gray-700 dark:text-white mb-2">
                    <span>Accuracy</span>
                    <span>{{ number_format($quizSession->score_percentage, 1) }}%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-white/20 rounded-full h-4">
                    <div class="bg-gradient-to-r from-green-400 to-blue-500 h-4 rounded-full transition-all duration-1000"
                        style="width: {{ $quizSession->score_percentage }}%"></div>
                </div>
            </div>

            <!-- Detailed Answers -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">📝 Answer Review</h3>
                <div class="space-y-4">
                    @foreach ($quizSession->userAnswers as $index => $answer)
                        <div
                            class="bg-gray-50 dark:bg-white/10 rounded-lg p-4 border-l-4 {{ $answer->is_correct ? 'border-green-500' : 'border-red-500' }} shadow-sm">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <p class="text-gray-800 dark:text-white font-semibold mb-2">
                                        Q{{ $index + 1 }}: {{ $answer->question_text }}
                                    </p>
                                    <div class="flex items-center space-x-4 text-sm">
                                        <span class="text-gray-600 dark:text-white/80">
                                            Your answer:
                                            <span
                                                class="{{ $answer->is_correct ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} font-semibold">
                                                {{ $answer->user_answer ?? 'No answer' }}
                                            </span>
                                        </span>
                                        @if (!$answer->is_correct)
                                            <span class="text-gray-600 dark:text-white/80">
                                                Correct answer:
                                                <span
                                                    class="text-green-600 dark:text-green-400 font-semibold">{{ $answer->correct_answer }}</span>
                                            </span>
                                        @endif
                                        <span class="text-gray-500 dark:text-white/60">⏱️ {{ $answer->time_taken }}s</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    @if ($answer->is_correct)
                                        <span class="text-2xl">✅</span>
                                    @else
                                        <span class="text-2xl">❌</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('quiz.start') }}"
                    class="flex-1 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-4 px-6 rounded-lg shadow-lg text-center transform transition hover:scale-105">
                    🔄 Take Another Quiz
                </a>
                <a href="{{ route('quiz.leaderboard') }}"
                    class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-bold py-4 px-6 rounded-lg shadow-lg text-center transform transition hover:scale-105">
                    🏆 View Leaderboard
                </a>
            </div>
        </div>
    </div>
@endsection
