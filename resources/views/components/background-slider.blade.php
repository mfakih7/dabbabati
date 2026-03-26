@props([
    // If you want a stronger overlay on some pages, pass e.g. overlay = 'bg-black/70'
    'overlay' => 'bg-black/55',
])

<div
    x-data="{ i: 0, total: 4, ms: 5000 }"
    x-init="
        setInterval(() => { i = (i + 1) % total }, ms);
    "
    class="fixed inset-0 -z-10"
    aria-hidden="true"
>
    <div class="absolute inset-0">
        <div
            class="absolute inset-0 bg-center bg-cover transition-opacity duration-1000 ease-in-out"
            :class="i === 0 ? 'opacity-100' : 'opacity-0'"
            style="background-image: url('/images/bg/slide1.svg');"
        ></div>
        <div
            class="absolute inset-0 bg-center bg-cover transition-opacity duration-1000 ease-in-out"
            :class="i === 1 ? 'opacity-100' : 'opacity-0'"
            style="background-image: url('/images/bg/slide2.svg');"
        ></div>
        <div
            class="absolute inset-0 bg-center bg-cover transition-opacity duration-1000 ease-in-out"
            :class="i === 2 ? 'opacity-100' : 'opacity-0'"
            style="background-image: url('/images/bg/slide3.svg');"
        ></div>
        <div
            class="absolute inset-0 bg-center bg-cover transition-opacity duration-1000 ease-in-out"
            :class="i === 3 ? 'opacity-100' : 'opacity-0'"
            style="background-image: url('/images/bg/slide4.svg');"
        ></div>
    </div>

    <!-- Readability overlay -->
    <div class="absolute inset-0 {{ $overlay }}"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/25"></div>
</div>

