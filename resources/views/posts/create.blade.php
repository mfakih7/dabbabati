<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    {{ __('Create Tank Post') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">{{ __('Add a title, a story, and an image. Keep it fun.') }}</p>
            </div>
            <a href="{{ route('posts.index') }}" class="hidden sm:inline-flex items-center px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-xs font-semibold uppercase tracking-widest shadow-sm hover:bg-indigo-50 transition">
                {{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10 sm:py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur border border-indigo-100 shadow-lg rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="space-y-6" x-data="{ preview: null }">
                    @csrf

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full !rounded-xl" :value="old('title')" required autofocus placeholder="e.g. Tank spotted at sunset" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="6" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Tell us what happened…">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="event_date" :value="__('Event Date')" />
                            <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full !rounded-xl" :value="old('event_date')" required />
                            <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="location_text" :value="__('Location (optional)')" />
                            <x-text-input id="location_text" name="location_text" type="text" class="mt-1 block w-full !rounded-xl" :value="old('location_text')" placeholder="e.g. Beirut, Lebanon" />
                            <x-input-error :messages="$errors->get('location_text')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="image" :value="__('Image')" />
                        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                            <div>
                                <input
                                    id="image"
                                    name="image"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full"
                                    required
                                    @change="preview = $event.target.files?.[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                />
                                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Accepted: jpg, jpeg, png, webp. Max 5MB.') }}
                                </p>
                            </div>
                            <div class="rounded-2xl border border-indigo-100 bg-indigo-50/40 overflow-hidden aspect-video flex items-center justify-center">
                                <template x-if="preview">
                                    <img :src="preview" alt="Preview" class="w-full h-full object-cover" />
                                </template>
                                <template x-if="!preview">
                                    <div class="text-sm text-gray-600 px-4 text-center">
                                        {{ __('Image preview will appear here.') }}
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('posts.index') }}" class="text-sm text-indigo-700 underline">
                            {{ __('Cancel') }}
                        </a>
                        <x-primary-button type="submit" class="!rounded-xl">
                            {{ __('Publish Post') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

