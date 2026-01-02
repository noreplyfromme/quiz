@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Questions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_questions'] }}</p>
                </div>
                <div class="text-4xl">❓</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Quiz Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_sessions'] }}</p>
                </div>
                <div class="text-4xl">📝</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Categories</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="text-4xl">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Completed Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['completed_sessions'] }}</p>
                </div>
                <div class="text-4xl">✅</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Active Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['active_sessions'] }}</p>
                </div>
                <div class="text-4xl">⏳</div>
            </div>
        </div>
    </div>

    </div>

    <!-- Actions -->
    <div class="mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">⚠️ Danger Zone</h3>
            <p class="text-gray-600 mb-4">Resetting the leaderboard will delete <strong>ALL</strong> quiz history, sessions,
                and user scores. This action cannot be undone.</p>
            <form action="{{ route('admin.leaderboard.reset') }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete all leaderboard history? This cannot be undone.');">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                    🗑️ Reset Leaderboard & History
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sessions -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Recent Quiz Sessions</h3>
            </div>
            <div class="p-6">
                @if ($recentSessions->count() > 0)
                    <div class="space-y-4">
                        @foreach ($recentSessions as $session)
                            <div class="flex items-center justify-between border-b pb-3">
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ $session->user ? $session->user->name : 'Guest' }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $session->category ? $session->category->name : 'Mixed' }} -
                                        {{ ucfirst($session->difficulty_level ?? 'Mixed') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg text-gray-800">
                                        {{ number_format($session->score_percentage, 1) }}%
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $session->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No quiz sessions yet</p>
                @endif
            </div>
        </div>

        <!-- Top Scorers -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Top Scorers</h3>
            </div>
            <div class="p-6">
                @if ($topScorers->count() > 0)
                    <div class="space-y-4">
                        @foreach ($topScorers as $index => $user)
                            <div class="flex items-center justify-between border-b pb-3">
                                <div class="flex items-center">
                                    <span class="text-2xl mr-3">
                                        @if ($index === 0)
                                            🥇
                                        @elseif($index === 1)
                                            🥈
                                        @elseif($index === 2)
                                            🥉
                                        @else
                                            {{ $index + 1 }}.
                                        @endif
                                    </span>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg text-gray-800">{{ $user->total_score }}</p>
                                    <p class="text-sm text-gray-500">points</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No users yet</p>
                @endif
            </div>
        </div>
    </div>
@endsection
