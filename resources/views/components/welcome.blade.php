<section class="grid md:grid-cols-2 rounded-30 overflow-hidden bg-white">
    <div class="p-8 sm:p-12 self-center">
        <h1 class="montserrat-bold text-3xl sm:text-4xl tracking-tight break-words">Hola, {{ auth()->user()->name }}</h1>
        <p class="mt-3 text-gray break-words">{{ auth()->user()->email }}</p>
        <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-3 px-5 py-3 mt-8 rounded-10 a2blue-bg text-white poppins-semibold text-sm hover:brightness-90">
            Mi perfil <span aria-hidden="true">→</span>
        </a>
    </div>
    <img class="w-full h-52 md:h-96 object-cover" src="{{ asset('paisaje.svg') }}" alt="">
</section>
