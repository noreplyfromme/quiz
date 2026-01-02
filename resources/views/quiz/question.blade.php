@extends('layouts.app')

@section('title', 'Question')

@section('content')
    <div class="max-w-4xl mx-auto px-4">
        <!-- Progress Bar -->
        <div class="mb-6">
            <div class="flex justify-between text-gray-900 dark:text-white mb-2">
                <span class="font-semibold">Question {{ $currentQuestionNumber }} of {{ $totalQuestions }}</span>
                <span id="timer"
                    class="font-bold text-2xl text-yellow-500 dark:text-yellow-300">{{ $timeLimit }}</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-white/20 rounded-full h-3">
                <div class="bg-gradient-to-r from-green-400 to-blue-500 h-3 rounded-full transition-all duration-300"
                    style="width: {{ ($currentQuestionNumber / $totalQuestions) * 100 }}%"></div>
            </div>
        </div>

        <!-- Question Card -->
        <div
            class="bg-white/80 dark:bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200 dark:border-white/20 transition-all duration-500">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8 text-center">
                {{ $questionData['question_text'] }}
            </h2>

            <!-- Answer Options -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="options-container">
                <button onclick="selectAnswer('A')"
                    class="answer-option group bg-gray-50 dark:bg-white/20 hover:bg-gray-100 dark:hover:bg-white/30 border-2 border-gray-200 dark:border-white/30 hover:border-pink-500 dark:hover:border-pink-400 rounded-xl p-6 text-left transition-all duration-200 transform hover:scale-105">
                    <div class="flex items-center">
                        <span
                            class="flex-shrink-0 w-10 h-10 bg-pink-500 rounded-full flex items-center justify-center text-white font-bold mr-4">A</span>
                        <span class="text-gray-800 dark:text-white text-lg">{{ $questionData['option_a'] }}</span>
                    </div>
                </button>

                <button onclick="selectAnswer('B')"
                    class="answer-option group bg-gray-50 dark:bg-white/20 hover:bg-gray-100 dark:hover:bg-white/30 border-2 border-gray-200 dark:border-white/30 hover:border-blue-500 dark:hover:border-blue-400 rounded-xl p-6 text-left transition-all duration-200 transform hover:scale-105">
                    <div class="flex items-center">
                        <span
                            class="flex-shrink-0 w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-4">B</span>
                        <span class="text-gray-800 dark:text-white text-lg">{{ $questionData['option_b'] }}</span>
                    </div>
                </button>

                <button onclick="selectAnswer('C')"
                    class="answer-option group bg-gray-50 dark:bg-white/20 hover:bg-gray-100 dark:hover:bg-white/30 border-2 border-gray-200 dark:border-white/30 hover:border-green-500 dark:hover:border-green-400 rounded-xl p-6 text-left transition-all duration-200 transform hover:scale-105">
                    <div class="flex items-center">
                        <span
                            class="flex-shrink-0 w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold mr-4">C</span>
                        <span class="text-gray-800 dark:text-white text-lg">{{ $questionData['option_c'] }}</span>
                    </div>
                </button>

                <button onclick="selectAnswer('D')"
                    class="answer-option group bg-gray-50 dark:bg-white/20 hover:bg-gray-100 dark:hover:bg-white/30 border-2 border-gray-200 dark:border-white/30 hover:border-yellow-500 dark:hover:border-yellow-400 rounded-xl p-6 text-left transition-all duration-200 transform hover:scale-105">
                    <div class="flex items-center">
                        <span
                            class="flex-shrink-0 w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold mr-4">D</span>
                        <span class="text-gray-800 dark:text-white text-lg">{{ $questionData['option_d'] }}</span>
                    </div>
                </button>
            </div>

            <!-- Skip Button -->
            <div class="mt-8 flex justify-center">
                <button onclick="selectAnswer(null)"
                    class="px-8 py-3 rounded-xl border-2 border-gray-300 dark:border-white/30 text-gray-400 dark:text-white/50 hover:border-gray-500 dark:hover:border-white hover:text-gray-600 dark:hover:text-white font-semibold transition-all duration-300 flex items-center group">
                    <span class="mr-2">Skip Question</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden form for submission -->
    <form id="answer-form" action="{{ route('quiz.answer') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="user_answer" id="user_answer">
        <input type="hidden" name="question_id" value="{{ $questionData['question_id'] }}">
        <input type="hidden" name="question_text" value="{{ $questionData['question_text'] }}">
        <input type="hidden" name="option_a" value="{{ $questionData['option_a'] }}">
        <input type="hidden" name="option_b" value="{{ $questionData['option_b'] }}">
        <input type="hidden" name="option_c" value="{{ $questionData['option_c'] }}">
        <input type="hidden" name="option_d" value="{{ $questionData['option_d'] }}">
        <input type="hidden" name="correct_answer" value="{{ $questionData['correct_answer'] }}">
        <input type="hidden" name="time_taken" id="time_taken">
    </form>
@endsection

@push('scripts')
    <script>
        let timeLeft = {{ $timeLimit }};
        let timerInterval;
        let answered = false;
        const startTime = Date.now();

        // Start countdown timer
        timerInterval = setInterval(function() {
            timeLeft--;
            document.getElementById('timer').textContent = timeLeft;

            // Change color as time runs out
            if (timeLeft <= 10) {
                document.getElementById('timer').classList.add('text-red-500');
                document.getElementById('timer').classList.remove('text-yellow-300');
            }

            // Auto-submit when time expires
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                if (!answered) {
                    submitAnswer(null); // Submit with no answer
                }
            }
        }, 1000);

        function selectAnswer(answer) {
            if (answered) return;

            answered = true;
            clearInterval(timerInterval);

            // Disable all buttons
            const buttons = document.querySelectorAll('.answer-option');
            buttons.forEach(btn => btn.disabled = true);

            submitAnswer(answer);
        }

        function submitAnswer(answer) {
            const timeTaken = Math.floor((Date.now() - startTime) / 1000);

            document.getElementById('user_answer').value = answer || '';
            document.getElementById('time_taken').value = timeTaken;

            // Submit via AJAX
            const form = document.getElementById('answer-form');
            const formData = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.completed) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.href = data.redirect;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback to regular form submission
                    form.submit();
                });
        }
    </script>
@endpush
