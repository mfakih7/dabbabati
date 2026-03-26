<x-app-layout>
    <div class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pt-2 sm:pt-4 mb-12">
                <x-page-blurb-header />
            </div>

            <div class="max-w-xl mx-auto mb-8" style="padding: 20px;;">
                <form method="GET" action="{{ route('posts.index') }}" class="flex items-center gap-2 bg-white/85 backdrop-blur border border-white/20 shadow-md rounded-full px-3 py-2">
                    <x-text-input name="q" class="w-full !rounded-full !border-0 !ring-0 focus:!ring-0" :value="request('q')" placeholder="Search…" />
                    <button type="submit" class="shrink-0 px-4 py-2 rounded-full bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest hover:bg-indigo-500">
                        {{ __('Search') }}
                    </button>
                    @if(request()->filled('q'))
                        <a href="{{ route('posts.index') }}" class="shrink-0 text-xs font-semibold text-indigo-700 underline">
                            {{ __('Clear') }}
                        </a>
                    @endif
                </form>
            </div>

            @php
                $posts->getCollection()->loadMissing([
                    'user.profile',
                    'likes',
                    'comments' => fn ($q) => $q->latest()->take(3)->with('user.profile'),
                ]);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-center">
                @forelse ($posts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/60 p-10 text-center">
                        <div class="text-lg font-semibold text-gray-900">{{ __('No posts found.') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Try a different search… or be the first to post something ridiculous.') }}</div>
                        <div class="mt-4">
                            @auth
                                <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-500 transition">
                                    {{ __('Create Post') }}
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-500 transition">
                                    {{ __('Join to Create') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

