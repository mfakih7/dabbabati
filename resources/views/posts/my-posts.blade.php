<x-app-layout>
    <div class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pt-2 sm:pt-4 mb-12">
                <x-page-blurb-header />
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
                    <x-post-card :post="$post" :show-owner-actions="true" />
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/60 p-10 text-center">
                        <div class="text-lg font-semibold text-gray-900">{{ __('You have no posts yet.') }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ __('Create one. Make it loud. Make it tank.') }}</div>
                        <div class="mt-4">
                            <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-500 transition">
                                {{ __('Create Post') }}
                            </a>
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

