@extends('layouts.admin')

@section('page-title', 'Analytics')

@section('content')
    <!-- Questions by Category -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">📚 Questions by Category</h3>
        <div class="space-y-3">
            @foreach ($questionsByCategory as $category)
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">{{ $category->name }}</span>
                    <div class="flex items-center">
                        <div class="w-64 bg-gray-200 rounded-full h-4 mr-3">
                            <div class="bg-blue-600 h-4 rounded-full"
                                style="width: {{ ($category->questions_count / max($questionsByCategory->max('questions_count'), 1)) * 100 }}%">
                            </div>
                        </div>
                        <span class="text-gray-800 font-semibold">{{ $category->questions_count }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sessions by Difficulty -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">⚡ Quiz Sessions by Difficulty</h3>
        <div class="grid grid-cols-3 gap-4">
            @foreach ($sessionsByDifficulty as $difficulty)
                <div class="bg-gray-50 rounded-lg p-4 text-center">
                    <div
                        class="text-3xl font-bold 
                    {{ $difficulty->difficulty_level === 'easy' ? 'text-green-600' : '' }}
                    {{ $difficulty->difficulty_level === 'medium' ? 'text-yellow-600' : '' }}
                    {{ $difficulty->difficulty_level === 'hard' ? 'text-red-600' : '' }}
                ">
                        {{ $difficulty->count }}
                    </div>
                    <div class="text-gray-600 mt-1">{{ ucfirst($difficulty->difficulty_level ?? 'Mixed') }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Average Scores by Category -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">📊 Average Scores by Category</h3>
        <div class="space-y-3">
            @foreach ($avgScoresByCategory as $stat)
                @if ($stat->category)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700">{{ $stat->category->name }}</span>
                        <div class="flex items-center">
                            <div class="w-64 bg-gray-200 rounded-full h-4 mr-3">
                                <div class="bg-green-600 h-4 rounded-full" style="width: {{ $stat->avg_score }}%"></div>
                            </div>
                            <span class="text-gray-800 font-semibold">{{ number_format($stat->avg_score, 1) }}%</span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
