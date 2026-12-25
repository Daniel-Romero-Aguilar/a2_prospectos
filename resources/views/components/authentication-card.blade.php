@props(['title'])

<main class="min-h-screen grid grid-rows-[auto_1fr] lg:grid-rows-1 lg:grid-cols-2">
    <div class="relative h-32 sm:h-48 lg:h-auto overflow-hidden darkblue-bg" aria-hidden="true">
        <img src="{{ asset('paisaje.svg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    </div>
    <section class="flex items-center justify-center px-6 py-10 sm:px-12">
        <div class="w-full max-w-md">
            {{ $logo }}
            <h1 class="mt-8 mb-6 montserrat-bold text-3xl sm:text-4xl tracking-tight">{{ $title }}</h1>
            {{ $slot }}
        </div>
    </section>
</main>
