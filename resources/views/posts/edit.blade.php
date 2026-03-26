<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    {{ __('Edit Post') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('Update your post and keep it fresh.') }}</p>
            </div>
            <a href="{{ route('posts.my') }}" class="inline-flex items-center px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-50 transition">
                {{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10 sm:py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ preview: null }">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full !rounded-xl" :value="old('title', $post->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="6" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('description', $post->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="event_date" :value="__('Event Date')" />
                            <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full !rounded-xl" :value="old('event_date', optional($post->event_date)->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="location_text" :value="__('Location (optional)')" />
                            <x-text-input id="location_text" name="location_text" type="text" class="mt-1 block w-full !rounded-xl" :value="old('location_text', $post->location_text)" />
                            <x-input-error :messages="$errors->get('location_text')" class="mt-2" />
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="text-sm text-gray-600">
                            {{ __('Current image') }}
                        </div>
                        <div class="aspect-video bg-gray-100 rounded-2xl overflow-hidden">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($post->image_path) }}"
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover"
                            />
                        </div>

                        <div>
                            <x-input-label for="image" :value="__('Replace image (optional)')" />
                            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                                <div>
                                    <input
                                        id="image"
                                        name="image"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="block w-full"
                                        @change="preview = $event.target.files?.[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                    />
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-600">{{ __('Pick a new image only if you want to replace it.') }}</p>
                                </div>
                                <div class="rounded-2xl border border-indigo-100 bg-indigo-50/40 overflow-hidden aspect-video flex items-center justify-center">
                                    <template x-if="preview">
                                        <img :src="preview" alt="Preview" class="w-full h-full object-cover" />
                                    </template>
                                    <template x-if="!preview">
                                        <div class="text-sm text-gray-600 px-4 text-center">
                                            {{ __('New image preview will appear here.') }}
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-3 py-2 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-rose-50 transition">
                                {{ __('Delete post') }}
                            </button>
                        </form>

                        <x-primary-button type="submit" class="!rounded-xl">
                            {{ __('Save changes') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

