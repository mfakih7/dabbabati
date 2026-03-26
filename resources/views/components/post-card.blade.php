@props([
    'post',
    'showOwnerActions' => false,
])

@php
    /** @var \App\Models\Post $post */
    $post->loadMissing([
        'user.profile',
        'likes',
        // If comments were loaded with a limit upstream, keep that; otherwise we still render safely.
        'comments.user.profile',
    ]);

    $displayName = optional($post->user->profile)->display_name ?: $post->user->name;
    $likesCount = $post->likes_count ?? ($post->relationLoaded('likes') ? $post->likes->count() : $post->likesCount());
    $commentsCount = $post->comments_count ?? ($post->relationLoaded('comments') ? $post->comments->count() : $post->commentsCount());
    $liked = auth()->check() && $post->relationLoaded('likes')
        ? $post->likes->contains('user_id', auth()->id())
        : false;

    $latestComments = $post->relationLoaded('comments')
        ? $post->comments->sortByDesc('created_at')->take(3)
        : collect();
@endphp

<div class="w-full max-w-sm mx-auto bg-white rounded-2xl shadow-lg overflow-hidden border border-white/20">
    <div class="w-full h-72 bg-gray-100 flex items-center justify-center">
        <img
            src="{{ \Illuminate\Support\Facades\Storage::url($post->image_path) }}"
            alt="{{ $post->title }}"
            class="max-h-full max-w-full object-contain"
            loading="lazy"
        />
    </div>

    <div class="bg-white p-4 space-y-3">
        <div class="space-y-1">
            <div class="text-base font-semibold text-gray-900 line-clamp-2">
                {{ $post->title }}
            </div>
            <div class="text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $displayName }}</span>
                <span class="text-gray-300 mx-1">•</span>
                <span>{{ optional($post->event_date)->format('M j, Y') }}</span>
            </div>
        </div>

        <div class="flex items-center justify-between text-sm text-gray-600">
            <div>
                <span class="font-semibold text-gray-900">{{ $likesCount }}</span> {{ __('likes') }}
            </div>
            <div>
                <span class="font-semibold text-gray-900">{{ $commentsCount }}</span> {{ __('comments') }}
            </div>
        </div>

        <div class="flex items-center gap-2">
            @auth
                <form method="POST" action="{{ route('posts.like', $post) }}">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-1.5 rounded-md border text-xs font-medium transition
                            {{ $liked ? 'border-indigo-200 text-indigo-700 bg-indigo-50 hover:bg-indigo-100' : 'border-gray-200 text-gray-700 bg-white hover:bg-gray-50' }}"
                    >
                        {{ $liked ? __('Unlike') : __('Like') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('comments.store', $post) }}" class="flex-1 flex items-center gap-2">
                    @csrf
                    <input
                        type="text"
                        name="content"
                        placeholder="Comment…"
                        class="flex-1 rounded-md border-gray-200 text-xs py-2 focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <button type="submit" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-xs font-medium hover:bg-indigo-500">
                        {{ __('Send') }}
                    </button>
                </form>
            @else
                <div class="text-xs text-gray-600">
                    <a href="{{ route('login') }}" class="underline text-indigo-700">{{ __('Login') }}</a>
                    {{ __('to like and comment.') }}
                </div>
            @endauth
        </div>

        @if ($showOwnerActions)
            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('posts.edit', $post) }}" class="px-3 py-1.5 rounded-md border border-gray-200 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50">
                    {{ __('Edit') }}
                </a>
                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-md border border-rose-200 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100">
                        {{ __('Delete') }}
                    </button>
                </form>
            </div>
        @endif

        @if ($latestComments->isNotEmpty())
            <div class="space-y-1.5">
                @foreach ($latestComments as $comment)
                    @php
                        $commentName = optional($comment->user->profile)->display_name ?: $comment->user->name;
                    @endphp
                    <div class="text-xs text-gray-700">
                        <span class="font-medium text-gray-900">{{ $commentName }}</span>
                        <span class="text-gray-300 mx-1">•</span>
                        <span class="text-gray-500">{{ optional($comment->created_at)->diffForHumans() }}</span>
                        <div class="mt-0.5 text-gray-800 line-clamp-2">
                            {{ $comment->content }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

