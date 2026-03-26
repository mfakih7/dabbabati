<x-app-layout>
    @php
        // Use the already-provided homepage collection as the feed, and eager-load
        // what we need for interactions without changing controller logic.
        $feedPosts = $latestPosts;
        $feedPosts->loadMissing([
            'user.profile',
            'likes',
            'comments' => fn ($q) => $q->latest()->take(3)->with('user.profile'),
        ]);
    @endphp

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pt-2 sm:pt-4 mb-12">
                <x-page-blurb-header />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-center">
                @forelse ($feedPosts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <div class="py-20 text-center">
                        <div class="text-gray-900 font-semibold">{{ __('No posts yet. Be the first to post something.') }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

