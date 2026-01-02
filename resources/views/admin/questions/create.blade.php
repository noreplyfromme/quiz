@extends('layouts.admin')

@section('page-title', 'Create Question')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-lg shadow p-8">
            <form action="{{ route('admin.questions.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-gray-700 font-semibold mb-2">Category *</label>
                        <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Question Text -->
                    <div>
                        <label for="question_text" class="block text-gray-700 font-semibold mb-2">Question Text *</label>
                        <textarea name="question_text" id="question_text" rows="3" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('question_text') border-red-500 @enderror">{{ old('question_text') }}</textarea>
                        @error('question_text')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Options -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="option_a" class="block text-gray-700 font-semibold mb-2">Option A *</label>
                            <input type="text" name="option_a" id="option_a" value="{{ old('option_a') }}" required
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('option_a') border-red-500 @enderror">
                            @error('option_a')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="option_b" class="block text-gray-700 font-semibold mb-2">Option B *</label>
                            <input type="text" name="option_b" id="option_b" value="{{ old('option_b') }}" required
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('option_b') border-red-500 @enderror">
                            @error('option_b')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="option_c" class="block text-gray-700 font-semibold mb-2">Option C *</label>
                            <input type="text" name="option_c" id="option_c" value="{{ old('option_c') }}" required
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('option_c') border-red-500 @enderror">
                            @error('option_c')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="option_d" class="block text-gray-700 font-semibold mb-2">Option D *</label>
                            <input type="text" name="option_d" id="option_d" value="{{ old('option_d') }}" required
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('option_d') border-red-500 @enderror">
                            @error('option_d')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Correct Answer -->
                    <div>
                        <label for="correct_answer" class="block text-gray-700 font-semibold mb-2">Correct Answer *</label>
                        <select name="correct_answer" id="correct_answer" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('correct_answer') border-red-500 @enderror">
                            <option value="">Select Correct Answer</option>
                            <option value="A" {{ old('correct_answer') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('correct_answer') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('correct_answer') == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ old('correct_answer') == 'D' ? 'selected' : '' }}>D</option>
                        </select>
                        @error('correct_answer')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Difficulty Level -->
                    <div>
                        <label for="difficulty_level" class="block text-gray-700 font-semibold mb-2">Difficulty Level
                            *</label>
                        <select name="difficulty_level" id="difficulty_level" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('difficulty_level') border-red-500 @enderror">
                            <option value="">Select Difficulty</option>
                            <option value="easy" {{ old('difficulty_level') == 'easy' ? 'selected' : '' }}>Easy</option>
                            <option value="medium" {{ old('difficulty_level') == 'medium' ? 'selected' : '' }}>Medium
                            </option>
                            <option value="hard" {{ old('difficulty_level') == 'hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                        @error('difficulty_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 text-gray-700">Active</label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-4">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                            Create Question
                        </button>
                        <a href="{{ route('admin.questions.index') }}"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-semibold transition">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
