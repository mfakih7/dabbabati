<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    {{ __('Profile') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('Your corner of dabbabati.') }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                {{ __('Edit Profile') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl p-6 sm:p-8">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-20 h-20 rounded-2xl bg-indigo-50 overflow-hidden shrink-0 border border-indigo-100">
                            @if ($profile?->avatar)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($profile->avatar) }}" alt="Avatar" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-indigo-700 text-xs font-semibold uppercase tracking-widest">
                                    {{ __('Tank') }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <div class="text-2xl font-semibold text-gray-900">
                                {{ $profile?->display_name ?: $user->name }}
                            </div>
                            <div class="text-sm text-gray-600">{{ $user->email }}</div>
                            @if ($profile?->country)
                                <div class="text-sm text-gray-600 mt-1">
                                    <span class="font-medium">{{ __('Country:') }}</span> {{ $profile->country }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="text-sm text-gray-600">{{ __('Total likes received') }}</div>
                        <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalLikesReceived }}</div>
                    </div>
                </div>

                @if ($profile?->bio)
                    <div class="mt-6 text-gray-800 whitespace-pre-line">
                        {{ $profile->bio }}
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/60 p-6 text-sm text-gray-700">
                        <span class="font-semibold text-gray-900">{{ __('Bio is empty.') }}</span>
                        {{ __("Add a short bio so people know what kind of tank energy you're running.") }}
                    </div>
                @endif
            </div>

            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-lg font-extrabold tracking-tight text-gray-900">{{ __('Your posts') }}</h3>
                    <a href="{{ route('posts.create') }}" class="inline-flex items-center px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-50 transition">
                        {{ __('Create Post') }}
                    </a>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($posts as $post)
                        <a href="{{ route('posts.show', $post->slug) }}" class="group block border border-indigo-100 rounded-2xl overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
                            <div class="aspect-video bg-gray-100 overflow-hidden">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div class="p-5 space-y-2">
                                <div class="font-semibold text-gray-900 line-clamp-2 group-hover:text-indigo-700 transition">{{ $post->title }}</div>
                                <div class="text-sm text-gray-600 flex items-center gap-2">
                                    {{ optional($post->event_date)->format('M j, Y') }}
                                </div>
                                <div class="text-sm text-gray-600 flex items-center gap-4">
                                    <span><span class="font-semibold text-gray-900">{{ $post->likes_count }}</span> {{ __('likes') }}</span>
                                    <span><span class="font-semibold text-gray-900">{{ $post->comments_count }}</span> {{ __('comments') }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/60 p-10 text-center">
                            <div class="text-lg font-semibold text-gray-900">{{ __('No posts yet.') }}</div>
                            <div class="mt-1 text-sm text-gray-600">{{ __('Make your first post and claim the battlefield.') }}</div>
                            <div class="mt-4">
                                <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-500 transition">
                                    {{ __('Create Post') }}
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

