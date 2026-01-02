@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    <div class="max-w-6xl mx-auto px-4">
        <div
            class="bg-white/80 dark:bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200 dark:border-white/20 transition-all duration-500">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white text-center mb-8">🏆 Leaderboard</h1>

            <!-- Filters -->
            <form method="GET" action="{{ route('quiz.leaderboard') }}" class="mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <select name="category_id"
                        class="px-4 py-3 rounded-lg bg-gray-50 dark:bg-white/20 border border-gray-300 dark:border-white/30 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500 transition-all">
                        <option value="" class="text-gray-900">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }} class="text-gray-900">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="difficulty_level"
                        class="px-4 py-3 rounded-lg bg-gray-50 dark:bg-white/20 border border-gray-300 dark:border-white/30 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500 transition-all">
                        <option value="" class="text-gray-900">All Difficulties</option>
                        <option value="easy" {{ request('difficulty_level') == 'easy' ? 'selected' : '' }}
                            class="text-gray-900">Easy</option>
                        <option value="medium" {{ request('difficulty_level') == 'medium' ? 'selected' : '' }}
                            class="text-gray-900">Medium</option>
                        <option value="hard" {{ request('difficulty_level') == 'hard' ? 'selected' : '' }}
                            class="text-gray-900">Hard</option>
                    </select>

                    <button type="submit"
                        class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-lg transition">
                        Apply Filters
                    </button>
                </div>
            </form>

            <!-- Leaderboard Table -->
            @if ($sessions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-white/20">
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Rank</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Player</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Category</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Difficulty</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Score</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Correct</th>
                                <th class="text-left text-gray-700 dark:text-white font-semibold py-3 px-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sessions as $index => $session)
                                <tr
                                    class="border-b border-gray-100 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                                    <td class="py-4 px-4">
                                        @if ($index < 3)
                                            <span class="text-2xl">
                                                @if ($index === 0)
                                                    🥇
                                                @elseif($index === 1)
                                                    🥈
                                                @else
                                                    🥉
                                                @endif
                                            </span>
                                        @else
                                            <span class="text-gray-600 dark:text-white/80">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-gray-900 dark:text-white font-semibold">
                                            {{ $session->user ? $session->user->name : 'Guest' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-gray-600 dark:text-white/80 flex items-center">
                                            {{ $session->category ? $session->category->name : 'Mixed' }}
                                            @if ($session->category && $session->category->slug === 'all-about-nepal')
                                                <img src="{{ asset('images/nepal.svg') }}" alt="Nepal Flag"
                                                    class="h-4 w-auto ml-2 inline-block">
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $session->difficulty_level === 'easy' ? 'bg-green-100 text-green-800 dark:bg-green-500/30 dark:text-green-300' : '' }}
                                        {{ $session->difficulty_level === 'medium' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/30 dark:text-yellow-300' : '' }}
                                        {{ $session->difficulty_level === 'hard' ? 'bg-red-100 text-red-800 dark:bg-red-500/30 dark:text-red-300' : '' }}
                                        {{ !$session->difficulty_level ? 'bg-gray-100 text-gray-800 dark:bg-gray-500/30 dark:text-gray-300' : '' }}
                                    ">
                                            {{ ucfirst($session->difficulty_level ?? 'Mixed') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-gray-900 dark:text-white font-bold text-lg">
                                            {{ number_format($session->score_percentage, 1) }}%
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-gray-600 dark:text-white/80">
                                            {{ $session->correct_answers }}/{{ $session->total_questions }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-gray-500 dark:text-white/60 text-sm">
                                            {{ $session->completed_at->diffForHumans() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">🏆</div>
                    <p class="text-gray-600 dark:text-white/80 text-lg">No quiz sessions found. Be the first to complete a
                        quiz!</p>
                    <a href="{{ route('quiz.start') }}"
                        class="inline-block mt-6 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-3 px-8 rounded-lg transition">
                        Start Quiz
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
