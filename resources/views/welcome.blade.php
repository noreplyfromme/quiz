@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="relative">
        <!-- Hero Section -->
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-20">

            <!-- Text Content -->
            <div class="lg:w-1/2 space-y-8 animate-fade-in-up">
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 bg-brand-100 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 rounded-full text-sm font-bold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
                    The #1 Learning Platform
                </div>

                <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight tracking-tight text-gray-900 dark:text-white">
                    Learn, Play, <br>
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-accent-500">Dominate.</span>
                </h1>

                <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed max-w-lg">
                    Challenge yourself with thousands of questions across history, science, math, and more. Compete globally
                    and track your progress.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('quiz.start') }}"
                        class="inline-flex justify-center items-center px-8 py-4 text-lg font-bold text-white transition-all transform bg-brand-600 rounded-2xl hover:bg-brand-700 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-500/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                        Start a Quiz
                        <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="{{ route('quiz.leaderboard') }}"
                        class="inline-flex justify-center items-center px-8 py-4 text-lg font-bold text-gray-700 dark:text-gray-200 transition-all transform bg-white dark:bg-white/10 border border-gray-200 dark:border-white/10 rounded-2xl hover:bg-gray-50 dark:hover:bg-white/20 hover:-translate-y-1 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200">
                        View Leaderboard
                    </a>
                </div>

                <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                    <div class="flex -space-x-2">
                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 border-2 border-white dark:border-gray-900">
                        </div>
                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-teal-500 border-2 border-white dark:border-gray-900">
                        </div>
                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-400 to-red-500 border-2 border-white dark:border-gray-900">
                        </div>
                    </div>
                    <p>Join <span class="font-bold text-gray-800 dark:text-white">10,000+</span> active learners today.</p>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="lg:w-1/2 relative lg:h-[600px] flex items-center justify-center">
                <!-- Blobs -->
                <div
                    class="absolute top-10 right-10 w-64 h-64 bg-accent-200/50 dark:bg-accent-500/20 rounded-full blur-3xl mix-blend-multiply dark:mix-blend-overlay animate-blob">
                </div>
                <div
                    class="absolute bottom-10 left-10 w-64 h-64 bg-brand-200/50 dark:bg-brand-500/20 rounded-full blur-3xl mix-blend-multiply dark:mix-blend-overlay animate-blob animation-delay-2000">
                </div>

                <!-- Main Image -->
                <div class="relative z-10 animate-float">
                    <img src="{{ asset('images/hero.png') }}" alt="Quiz Landscape"
                        class="w-full max-w-lg drop-shadow-2xl hover:scale-105 transition-transform duration-500">
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="mt-24 mb-12">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold tracking-wide text-brand-600 uppercase">Features</h2>
                <p class="mt-2 text-3xl font-extrabold leading-8 tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Everything you need to <br> master any subject.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="p-8 bg-white dark:bg-white/5 rounded-3xl border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/50 dark:shadow-none transition-all hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/10 group">
                    <div
                        class="w-14 h-14 bg-brand-100 dark:bg-brand-900/50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Smart Questions</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Our AI-curated question bank ensures you never get bored. Questions adapt to your skill level.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="p-8 bg-white dark:bg-white/5 rounded-3xl border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/50 dark:shadow-none transition-all hover:-translate-y-2 hover:shadow-2xl hover:shadow-accent-500/10 group">
                    <div
                        class="w-14 h-14 bg-accent-100 dark:bg-accent-900/50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Real-time Battles</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Challenge friends or random opponents in real-time. Prove who has the fastest brain.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="p-8 bg-white dark:bg-white/5 rounded-3xl border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/50 dark:shadow-none transition-all hover:-translate-y-2 hover:shadow-2xl hover:shadow-teal-500/10 group">
                    <div
                        class="w-14 h-14 bg-teal-100 dark:bg-teal-900/50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Detailed Analytics</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Track your progress over time with beautiful charts. Identify your weak spots and improve.
                    </p>
                </div>
            </div>
        </div>

        <!-- Human Touch Section -->
        <div
            class="mt-24 relative rounded-3xl overflow-hidden bg-brand-600 dark:bg-brand-900 px-6 py-16 sm:px-12 sm:py-24 text-center">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>
            <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Ready to test your limits?
                </h2>
                <p class="text-lg text-brand-100">
                    Join a community of curious minds. It's free, fun, and designed for humans like you.
                </p>
                <a href="{{ route('register') }}"
                    class="inline-block px-8 py-4 text-lg font-bold text-brand-600 bg-white rounded-2xl shadow-lg hover:bg-gray-50 hover:scale-105 transition-transform duration-300">
                    Create Free Account
                </a>
            </div>
        </div>
    </div>

    <style>
        /* Custom Animations for that 'Human' feel */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .pattern-dots {
            background-image: radial-gradient(circle, white 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
@endsection
