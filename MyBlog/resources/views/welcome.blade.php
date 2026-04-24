<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>MyBlog - Home</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            body { font-family: 'Nunito', sans-serif; }
        </style>
        
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="antialiased bg-gray-50 dark:bg-gray-900">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            @include('components.navbar')

            <!-- Page Content -->
            <main class="flex-grow">
                <!-- Hero Section -->
                <div class="relative bg-blue-600 dark:bg-blue-800 text-white py-20">
                    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h1 class="text-5xl font-bold mb-4">Welcome to MyBlog</h1>
                        <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                            Share your thoughts, stories, and ideas with our community. Read, write, and connect with amazing people.
                        </p>
                        <div class="mt-8 flex justify-center space-x-4">
                            @auth
                                <a href="{{ route('posts.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-medium hover:bg-gray-100 transition">
                                    View All Posts
                                </a>
                                <a href="{{ route('posts.create') }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg font-medium hover:bg-blue-400 transition">
                                    Write a Post
                                </a>
                            @else
                                <a href="{{ route('posts.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-medium hover:bg-gray-100 transition">
                                    Explore Posts
                                </a>
                                <a href="{{ route('register') }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg font-medium hover:bg-blue-400 transition">
                                    Get Started
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Why MyBlog?</h2>
                        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            We provide the best platform for writers and readers to connect and share meaningful content.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Easy to Write</h3>
                            <p class="text-gray-600 dark:text-gray-400">
                                Our simple editor lets you focus on your content without distractions.
                            </p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Engage with Others</h3>
                            <p class="text-gray-600 dark:text-gray-400">
                                Like and comment on posts to connect with the community.
                            </p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Safe & Secure</h3>
                            <p class="text-gray-600 dark:text-gray-400">
                                Your content is protected with industry-standard security.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts Preview -->
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Recent Posts</h2>
                        <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                            View All →
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($posts ?? [] as $post)
                            <article class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                                <div class="p-6">
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        <span>{{ $post->user->name }}</span>
                                        <span class="mx-2">•</span>
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                        <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3 mb-4">
                                        {{ Str::limit(strip_tags($post->content), 100) }}
                                    </p>
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                </svg>
                                                {{ $post->likes->count() }}
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                                                </svg>
                                                {{ $post->comments->count() }}
                                            </span>
                                        </div>
                                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                                <p>No posts yet. Be the first to create one!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="text-center text-gray-500 dark:text-gray-400">
                        <p>&copy; {{ date('Y') }} MyBlog. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
