@extends('layouts.admin')

@section('page-title', 'Bulk Upload Questions')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Upload Questions via CSV</h2>

            <!-- Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h3 class="font-semibold text-blue-900 mb-2">📋 Instructions</h3>
                <ol class="list-decimal list-inside text-blue-800 space-y-1">
                    <li>Download the CSV template below (for CSV uploads)</li>
                    <li><strong>OR</strong> Prepare JSON files and zip them (Filename = Category Name)</li>
                    <li>Upload the CSV or ZIP file</li>
                </ol>

                <div class="mt-4">
                    <a href="{{ route('admin.questions.bulk.template') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                        📥 Download CSV Template
                    </a>
                </div>
            </div>

            <!-- CSV Format Info -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                <h3 class="font-semibold text-gray-900 mb-2">Supported Formats</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>
                        <strong>CSV:</strong> Standard comma-separated format.
                        <code class="block bg-gray-800 text-green-400 p-2 mt-1 rounded text-xs overflow-x-auto">
                            category_id, question_text, option_a, option_b, option_c, option_d, correct_answer,
                            difficulty_level
                        </code>
                    </li>
                    <li>
                        <strong>ZIP (JSON):</strong> Upload a .zip file containing .json files.
                        <p class="text-xs text-gray-500 mt-1">
                            The system will try to match the filename (e.g., "General Knowledge.json") to a Category.
                            Inside JSON, follow this structure: <code>[{"question_text": "...", ...}]</code>
                        </p>
                    </li>
                </ul>
            </div>

            <!-- Upload Form -->
            <form action="{{ route('admin.questions.bulk.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label for="file" class="block text-gray-700 font-semibold mb-2">Select File (CSV or ZIP) *</label>
                    <input type="file" name="file" id="file" accept=".csv,.txt,.zip,.json" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('file') border-red-500 @enderror">
                    @error('file')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex space-x-4">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                        📤 Upload Questions
                    </button>
                    <a href="{{ route('admin.questions.index') }}"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-semibold transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
