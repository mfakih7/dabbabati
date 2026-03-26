<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-6">
            <div class="min-w-0">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900 leading-tight">
                    {{ $post->title }}
                </h2>
                <div class="text-sm text-gray-600 mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                    @php
                        $displayName = optional($post->user->profile)->display_name ?: $post->user->name;
                    @endphp
                    <span class="font-medium text-gray-900">{{ $displayName }}</span>
                    <span class="text-gray-300">•</span>
                    <span>{{ optional($post->event_date)->format('M j, Y') }}</span>
                    @if ($post->location_text)
                        <span class="text-gray-300">•</span>
                        <span>{{ $post->location_text }}</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-50 transition">
                    {{ __('Back') }}
                </a>
                @auth
                    @can('update', $post)
                        <a href="{{ route('posts.edit', $post) }}" class="inline-flex items-center px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-50 transition">
                            {{ __('Edit') }}
                        </a>
                    @endcan
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="py-10 sm:py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl overflow-hidden">
                <div class="aspect-[16/9] bg-gray-100 overflow-hidden">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($post->image_path) }}"
                        alt="{{ $post->title }}"
                        class="w-full h-full object-cover"
                    />
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="prose prose-indigo max-w-none">
                        {{ $post->description }}
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="text-sm text-gray-600 flex items-center gap-4">
                            <span class="inline-flex items-center gap-2">
                                <span class="font-extrabold text-gray-900">{{ $post->likesCount() }}</span>
                                <span>{{ __('likes') }}</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <span class="font-extrabold text-gray-900">{{ $post->commentsCount() }}</span>
                                <span>{{ __('comments') }}</span>
                            </span>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('posts.like', $post) }}" class="inline-flex">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest shadow-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                    {{ ($liked ?? false) ? 'bg-white border border-indigo-200 text-indigo-700 hover:bg-indigo-50' : 'bg-indigo-600 text-white hover:bg-indigo-500' }}">
                                    <svg viewBox="0 0 20 20" class="h-4 w-4" fill="currentColor" aria-hidden="true">
                                        <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.657l-6.828-6.829a4 4 0 010-5.656z"/>
                                    </svg>
                                    {{ ($liked ?? false) ? __('Unlike') : __('Like') }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('reports.store', $post) }}">
                                @csrf
                                <input type="hidden" name="reason" value="Inappropriate content">
                                <x-secondary-button type="submit" class="!rounded-xl">
                                    {{ __('Report') }}
                                </x-secondary-button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl p-6 sm:p-8 space-y-5">
                <h3 class="text-lg font-extrabold tracking-tight text-gray-900">
                    {{ __('Comments') }}
                </h3>

                @auth
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3">
                        @csrf
                        <div>
                            <x-input-label for="content" :value="__('Add a comment')" />
                            <textarea id="content" name="content" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Write something fun…">{{ old('content') }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>
                        <div class="flex items-center justify-end">
                            <x-primary-button type="submit" class="!rounded-xl">
                                {{ __('Post Comment') }}
                            </x-primary-button>
                        </div>
                    </form>
                @else
                    <div class="text-sm text-gray-600">
                        <a href="{{ route('login') }}" class="underline">{{ __('Login') }}</a>
                        {{ __('to add a comment.') }}
                    </div>
                @endauth

                <div class="space-y-4 pt-1">
                    @forelse ($post->comments as $comment)
                        <div class="border border-indigo-100 rounded-2xl p-5 bg-white">
                            <div class="flex items-center justify-between gap-4">
                                <div class="text-sm text-gray-600">
                                    @php
                                        $commentName = optional($comment->user->profile)->display_name ?: $comment->user->name;
                                    @endphp
                                    <span class="font-medium text-gray-900">{{ $commentName }}</span>
                                    <span class="text-gray-400">•</span>
                                    <span>{{ optional($comment->created_at)->diffForHumans() }}</span>
                                </div>

                                @auth
                                    @can('delete', $comment)
                                        <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold uppercase tracking-widest text-rose-600 hover:text-rose-700 underline">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    @endcan
                                @endauth
                            </div>

                            <div class="mt-3 text-gray-800 whitespace-pre-line">
                                {{ $comment->content }}
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/60 p-8 text-center">
                            <div class="text-sm font-semibold text-gray-900">{{ __('No comments yet.') }}</div>
                            <div class="mt-1 text-sm text-gray-600">{{ __('Be the first to leave tracks.') }}</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

