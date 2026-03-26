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
    <body class="font-sans antialiased text-gray-900">
        <!-- Global full-page background slider (images only) -->
        <div id="bg-slider" class="fixed inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-center bg-cover opacity-100 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide1.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide2.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide3.jpeg');"></div>
                <div class="absolute inset-0 bg-center bg-cover opacity-0 transition-opacity duration-1000 ease-in-out" style="background-image: url('/images/bg/slide4.jpeg');"></div>
            </div>
            <!-- Readability overlay (no decoration) -->
            <div class="absolute inset-0 bg-black/60"></div>
        </div>

        <script>
            (function () {
                function init() {
                    var root = document.getElementById('bg-slider');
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

        <div class="min-h-screen relative z-0">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white/70 backdrop-blur border-b border-indigo-100">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                    <x-flash-messages />
                </div>

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
