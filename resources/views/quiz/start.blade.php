@extends('layouts.app')

@section('title', 'Start Quiz')

@section('content')
    <div class="max-w-4xl mx-auto px-4 relative z-10">
        <!-- Decorative Elements -->
        <div
            class="absolute -top-10 -left-10 w-32 h-32 bg-accent-400 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute -top-10 -right-10 w-32 h-32 bg-brand-400 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-blob animation-delay-2000">
        </div>

        <div
            class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-xl rounded-[2.5rem] shadow-2xl overflow-hidden border border-white/20 ring-1 ring-black/5 dark:ring-white/10">
            <div class="grid lg:grid-cols-5 min-h-[500px]">

                <!-- Sidebar / Visual Section -->
                <div
                    class="lg:col-span-2 bg-gradient-to-br from-brand-600 to-brand-800 p-8 text-white relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute inset-0 opacity-10 pattern-grid"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-900/50 to-transparent"></div>

                    <div class="relative z-10">
                        <span
                            class="inline-block px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-bold tracking-wider mb-4 border border-white/10 uppercase">
                            Game Mode
                        </span>
                        <h1 class="text-3xl font-extrabold leading-tight mb-2">Configure <br>Mission</h1>
                        <p class="text-brand-100/80 text-sm leading-relaxed">Customize your challenge parameters below. Good
                            luck!</p>
                    </div>

                    <div class="relative z-10 mt-8 lg:mt-0">
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                                <span class="text-xs font-bold uppercase tracking-wider opacity-75">System Status</span>
                            </div>
                            <div class="space-y-2">
                                <div class="h-1.5 w-full bg-brand-900/30 rounded-full overflow-hidden">
                                    <div class="h-full bg-accent-400 w-3/4 rounded-full"></div>
                                </div>
                                <div class="flex justify-between text-[10px] opacity-70">
                                    <span>Server Load</span>
                                    <span>Optimal</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Abstract Circles -->
                    <div
                        class="absolute -bottom-12 -right-12 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none">
                    </div>
                    <div
                        class="absolute top-1/2 -left-12 w-24 h-24 bg-accent-500/20 rounded-full blur-xl pointer-events-none">
                    </div>
                </div>

                <!-- Form Section -->
                <div class="lg:col-span-3 p-8 lg:p-10 bg-white dark:bg-gray-800/50">
                    @if (session('error'))
                        <div
                            class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('quiz.initiate') }}" method="POST" class="space-y-8">
                        @csrf

                        <!-- Category Input (Visual Dropdown) -->
                        <div class="space-y-3">
                            <label for="category_id"
                                class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider ml-1">Select
                                Topic</label>
                            <div class="relative group">
                                <select name="category_id" id="category_id"
                                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900/50 border-2 border-transparent focus:border-brand-500 focus:ring-0 focus:bg-white dark:focus:bg-gray-900 text-gray-900 dark:text-white font-bold text-lg transition-all duration-300 appearance-none cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-900/80">
                                    <option value="" class="text-gray-500">Random Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div
                                    class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400 group-hover:text-brand-500 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Difficulty (Visual Selector) -->
                        <div class="space-y-3">
                            <label
                                class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider ml-1">Difficulty
                                Level</label>
                            <div class="grid grid-cols-3 gap-3">
                                <!-- Easy -->
                                <label class="cursor-pointer relative">
                                    <input type="radio" name="difficulty_level" value="easy" class="peer sr-only">
                                    <div
                                        class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 text-center transition-all duration-200 hover:border-brand-200 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:peer-checked:bg-brand-900/20 peer-checked:text-brand-700 dark:peer-checked:text-brand-300 peer-checked:shadow-sm">
                                        <div class="text-2xl mb-1">🌱</div>
                                        <div class="text-sm font-bold">Easy</div>
                                    </div>
                                </label>

                                <!-- Medium -->
                                <label class="cursor-pointer relative">
                                    <input type="radio" name="difficulty_level" value="medium" class="peer sr-only"
                                        checked>
                                    <div
                                        class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 text-center transition-all duration-200 hover:border-accent-200 peer-checked:border-accent-500 peer-checked:bg-accent-50 dark:peer-checked:bg-accent-900/20 peer-checked:text-accent-700 dark:peer-checked:text-accent-300 peer-checked:shadow-sm">
                                        <div class="text-2xl mb-1">⚖️</div>
                                        <div class="text-sm font-bold">Medium</div>
                                    </div>
                                </label>

                                <!-- Hard -->
                                <label class="cursor-pointer relative">
                                    <input type="radio" name="difficulty_level" value="hard" class="peer sr-only">
                                    <div
                                        class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 text-center transition-all duration-200 hover:border-red-200 peer-checked:border-red-500 peer-checked:bg-red-50 dark:peer-checked:bg-red-900/20 peer-checked:text-red-700 dark:peer-checked:text-red-300 peer-checked:shadow-sm">
                                        <div class="text-2xl mb-1">🔥</div>
                                        <div class="text-sm font-bold">Hard</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Question Count with Slider Visual -->
                        <div class="space-y-3">
                            <label for="total_questions"
                                class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider ml-1">Question
                                Count</label>
                            <div class="relative">
                                <input type="number" name="total_questions" id="total_questions" value="10"
                                    min="1" max="50"
                                    class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-gray-900/50 border-2 border-transparent focus:border-brand-500 focus:ring-0 text-gray-900 dark:text-white font-bold text-lg text-center transition-all"
                                    required>
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 z-10">
                                    <button type="button" id="decrease-btn"
                                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700/50 rounded-full text-brand-600 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 z-10">
                                    <button type="button" id="increase-btn"
                                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700/50 rounded-full text-brand-600 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <p class="text-xs text-center text-gray-400 dark:text-gray-500">Recommended: 10-20 questions
                                for optimal focus.</p>
                        </div>

                        <!-- Action -->
                        <button type="submit"
                            class="w-full group relative inline-flex items-center justify-center p-0.5 mb-2 overflow-hidden text-sm font-medium text-gray-900 rounded-2xl group bg-gradient-to-br from-brand-600 to-accent-500 group-hover:from-brand-600 group-hover:to-accent-400 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-brand-300 dark:focus:ring-brand-800 transform transition hover:-translate-y-1 hover:shadow-xl active:translate-y-0 active:scale-95 duration-200">
                            <span
                                class="relative w-full px-6 py-4 bg-white dark:bg-gray-800 rounded-[14px] group-hover:bg-opacity-0 transition-all ease-in duration-200 flex items-center justify-center gap-3">
                                <span
                                    class="text-xl font-black tracking-tight text-gray-800 dark:text-white group-hover:text-white">START
                                    GAME</span>
                                <svg class="w-6 h-6 text-brand-600 group-hover:text-white transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .pattern-grid {
            background-image: linear-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('total_questions');
            const increaseBtn = document.getElementById('increase-btn');
            const decreaseBtn = document.getElementById('decrease-btn');

            if (input && increaseBtn && decreaseBtn) {
                increaseBtn.addEventListener('click', function() {
                    input.stepUp();
                });

                decreaseBtn.addEventListener('click', function() {
                    input.stepDown();
                });
            }
        });
    </script>
@endsection
