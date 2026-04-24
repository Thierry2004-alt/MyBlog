@extends('Layout')

@section('title', $post->title)

@push('styles')
<style>
    .post-content {
        line-height: 1.8;
        font-size: 1.1rem;
    }
    .post-content p {
        margin-bottom: 1.5rem;
    }
    .post-content h1, .post-content h2, .post-content h3 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 700;
        line-height: 1.3;
    }
    .post-content h1 { font-size: 2rem; }
    .post-content h2 { font-size: 1.75rem; }
    .post-content h3 { font-size: 1.5rem; }
    .post-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        margin: 1.5rem 0;
    }
    .post-content blockquote {
        border-left: 4px solid #3b82f6;
        padding-left: 1.5rem;
        margin: 1.5rem 0;
        font-style: italic;
        color: #64748b;
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 0.5rem;
    }
    .post-content ul, .post-content ol {
        margin: 1rem 0;
        padding-left: 2rem;
    }
    .post-content li {
        margin: 0.5rem 0;
    }
    .post-content code {
        background: #f1f5f9;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
        font-family: 'Monaco', 'Consolas', monospace;
        font-size: 0.9em;
    }
    .post-content pre {
        background: #1e293b;
        color: #e2e8f0;
        padding: 1.5rem;
        border-radius: 0.5rem;
        overflow-x: auto;
        margin: 1.5rem 0;
    }
    .post-content pre code {
        background: none;
        padding: 0;
        color: inherit;
    }
    .post-content hr {
        border: none;
        border-top: 2px solid #e2e8f0;
        margin: 2rem 0;
    }
    .post-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
    }
    .post-content th, .post-content td {
        border: 1px solid #e2e8f0;
        padding: 0.75rem;
        text-align: left;
    }
    .post-content th {
        background: #f8fafc;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Post Header -->
    <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                    ← Back to all posts
                </a>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white leading-tight mb-6">
                {{ $post->title }}
            </h1>
            
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $post->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $post->created_at->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                    @if ($post->is_published)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            <svg class="w-4 h-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Published
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            Draft
                        </span>
                    @endif
                </div>
                
                @auth
                    @if (Auth::id() == $post->user_id)
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('posts.edit', $post) }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <svg class="w-4 h-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                                Edit
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Post Content -->
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="p-8 md:p-12 post-content prose prose-lg dark:prose-invert max-w-none">
                <div class="text-gray-800 dark:text-gray-200 leading-relaxed">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>
            
            <!-- Post Actions -->
            <div class="px-8 md:px-12 py-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <!-- Like Button -->
                    <form action="{{ route('posts.like', $post) }}" method="POST" class="flex items-center">
                        @csrf
                        <button type="submit" 
                                class="flex items-center px-6 py-3 rounded-xl transition-all duration-200 
                                       {{ Auth::check() && $post->likes->contains('user_id', Auth::id()) 
                                          ? 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50'
                                          : 'bg-gray-100 dark:bg-gray-600/20 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600/30' }}">
                            <svg class="w-6 h-6 mr-3 {{ Auth::check() && $post->likes->contains('user_id', Auth::id()) ? 'fill-current' : '' }}" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span class="font-semibold">{{ $post->likes->count() }}</span>
                            <span class="ml-2 text-sm hidden sm:inline">
                                {{ Auth::check() && $post->likes->contains('user_id', Auth::id()) ? 'Liked' : 'Like' }}
                            </span>
                        </button>
                    </form>

                    <!-- Comment Count -->
                    <div class="flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-600/20 rounded-xl text-gray-600 dark:text-gray-400">
                        <svg class="w-6 h-6 mr-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                        </svg>
                        <span class="font-semibold">{{ $post->comments->count() }}</span>
                        <span class="ml-2 text-sm hidden sm:inline">Comments</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
            <div class="px-8 md:px-12 py-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                    </svg>
                    Discussion ({{ $post->comments->count() }})
                </h2>

                @auth
                    <!-- Comment Form -->
                    <form method="POST" action="{{ route('posts.comment', $post) }}" class="mb-8">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow">
                                <textarea name="comment" rows="3" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none transition"
                                    placeholder="Share your thoughts..." 
                                    style="min-height: 100px;"
                                ></textarea>
                                @error('comment')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                                <div class="flex justify-end mt-3">
                                    <button type="submit" 
                                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                        Post Comment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="text-center py-8 mb-8 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-xl">
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Join the conversation!</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Sign In to Comment
                        </a>
                    </div>
                @endauth

                <!-- Comments List -->
                <div class="space-y-4">
                    @forelse ($post->comments as $comment)
                        <div class="flex gap-4 p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-200">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $comment->user->name }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    @auth
                                        @if (Auth::id() == $comment->user_id || Auth::id() == $post->user_id)
                                            <form method="POST" action="{{ route('comments.delete', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium transition">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                                <p class="text-gray-700 dark:text-gray-300 mt-2 leading-relaxed">
                                    {{ $comment->comment }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400 text-lg">No comments yet</p>
                            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Be the first to start the conversation!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </article>
</div>
@endsection
