<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z" />
                        <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z" />
                    </svg>
                </div>
                <span class="text-lg font-bold text-gray-900 dark:text-white">MyBlog</span>
            </div>
            <div class="flex items-center space-x-6 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('welcome') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Home</a>
                <a href="{{ route('posts.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Posts</a>
                <a href="{{ route('welcome') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">About</a>
                <a href="{{ route('welcome') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Contact</a>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                © {{ date('Y') }} MyBlog. All rights reserved.
            </div>
        </div>
    </div>
</footer>
