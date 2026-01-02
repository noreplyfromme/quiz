@extends('layouts.admin')

@section('page-title', 'Questions Management')

@section('content')
    <!-- Action Bar -->
    <div class="flex justify-between items-center mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.questions.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                ➕ Add Question
            </a>
            <a href="{{ route('admin.questions.bulk.form') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                📤 Bulk Upload
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Search questions..." value="{{ request('search') }}"
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">

            <select name="category_id" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="difficulty_level" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Difficulties</option>
                <option value="easy" {{ request('difficulty_level') == 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="medium" {{ request('difficulty_level') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="hard" {{ request('difficulty_level') == 'hard' ? 'selected' : '' }}>Hard</option>
            </select>

            <button type="submit"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                🔍 Filter
            </button>
        </form>
    </div>

    <!-- Questions Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">ID</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Question</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Category</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Difficulty</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Answer</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Status</th>
                    <th class="text-left px-6 py-3 text-gray-700 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $question)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-600">{{ $question->id }}</td>
                        <td class="px-6 py-4 text-gray-800">
                            {{ Str::limit($question->question_text, 60) }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $question->category->name }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 rounded text-xs font-semibold
                            {{ $question->difficulty_level === 'easy' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $question->difficulty_level === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $question->difficulty_level === 'hard' ? 'bg-red-100 text-red-800' : '' }}
                        ">
                                {{ ucfirst($question->difficulty_level) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-800 font-semibold">{{ $question->correct_answer }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 rounded text-xs font-semibold {{ $question->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $question->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.questions.edit', $question) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    ✏️
                                </a>
                                <form action="{{ route('admin.questions.destroy', $question) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            No questions found. <a href="{{ route('admin.questions.create') }}"
                                class="text-blue-600 hover:underline">Add your first question</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $questions->links() }}
    </div>
@endsection
