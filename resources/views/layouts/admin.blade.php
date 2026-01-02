<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ config('app.name', 'Quiz App') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white">
            <div class="p-6">
                <h2 class="text-2xl font-bold">🎯 Admin Panel</h2>
            </div>

            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-pink-500' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.questions.index') }}"
                    class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.questions.*') ? 'bg-gray-800 border-l-4 border-pink-500' : '' }}">
                    ❓ Questions
                </a>
                <a href="{{ route('admin.categories.index') }}"
                    class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 border-l-4 border-pink-500' : '' }}">
                    📚 Categories
                </a>
                <a href="{{ route('admin.analytics') }}"
                    class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.analytics') ? 'bg-gray-800 border-l-4 border-pink-500' : '' }}">
                    📈 Analytics
                </a>

                <hr class="my-4 border-gray-700">

                <a href="{{ route('quiz.start') }}" class="block px-6 py-3 hover:bg-gray-800">
                    🏠 Back to Quiz
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-6 py-3 hover:bg-gray-800">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Top Bar -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-8 py-4">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <div class="text-gray-600">
                            Welcome, <span class="font-semibold">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="p-8">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
