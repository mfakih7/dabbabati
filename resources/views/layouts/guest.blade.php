<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Global full-page background slider (images only) -->
        <div id="bg-slider-guest" class="fixed inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-center bg-cover opacity-100 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide1.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide2.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide3.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide4.jpeg');"></div>
            </div>
            <!-- Dark overlay for readability -->
            <div class="absolute inset-0 bg-black/80"></div>
        </div>

        <script>
            (function () {
                function init() {
                    var root = document.getElementById('bg-slider-guest');
                    if (!root) return;
                    var slides = root.querySelectorAll(':scope > .absolute > div.absolute.inset-0.bg-center');
                    if (!slides || slides.length < 2) return;
                    var i = 0;
                    setInterval(function () {
                        slides[i].classList.remove('opacity-100');
                        slides[i].classList.add('opacity-0');
                        i = (i + 1) % slides.length;
                        slides[i].classList.remove('opacity-0');
                        slides[i].classList.add('opacity-100');
                    }, 5000);
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', init);
                } else {
                    init();
                }
            })();
        </script>

        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 pt-10 sm:pt-0">
            <div class="w-full sm:max-w-md">
                <a href="{{ route('login') }}" class="flex flex-col items-center gap-3">
                    <span class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-indigo-600 text-white shadow-sm">
                        <x-application-logo class="w-10 h-10 text-white" />
                    </span>
                    <div class="text-center">
                        <div class="text-3xl font-extrabold tracking-tight text-white">dabbabati</div>
                        <div class="text-sm text-white/80">Community Tank Posts</div>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-2xl overflow-hidden rounded-2xl border border-black/10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
