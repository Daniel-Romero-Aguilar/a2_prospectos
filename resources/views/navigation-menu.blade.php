<nav class="bg-white border-b border-slate-200">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 flex items-center justify-between h-80">
        <a wire:navigate href="{{ route('dashboard') }}" aria-label="Inicio"><x-application-mark class="w-16" /></a>
        <div class="flex items-center gap-4 sm:gap-8 text-sm poppins-semibold">
            <a wire:navigate href="{{ route('dashboard') }}" class="hover:underline aria-[current=page]:underline decoration-[var(--orange)] decoration-2 underline-offset-8" @if(request()->routeIs('dashboard') || request()->is('/')) aria-current="page" @endif>Inicio</a>
            <a href="{{ route('profile.show') }}" class="hover:underline aria-[current=page]:underline decoration-[var(--orange)] decoration-2 underline-offset-8" @if(request()->routeIs('profile.show')) aria-current="page" @endif>Mi perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-2 text-a2blue hover:underline" aria-label="Cerrar sesión">
                    <span class="hidden sm:inline">Cerrar sesión</span>
                    <svg viewBox="0 0 24 24" class="size-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3H4v18h6m-1-9h13m-5-5 5 5-5 5"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</nav>
