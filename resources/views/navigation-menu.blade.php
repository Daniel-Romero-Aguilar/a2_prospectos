<nav class="bg-white border-b border-slate-200">
    @php($showingProspects = request()->routeIs('dashboard') || request()->is('/'))
    <div @class(['mx-auto flex h-16 items-center justify-between px-4 sm:px-6', 'max-w-5xl' => $showingProspects, 'max-w-6xl' => !$showingProspects])>
        <a wire:navigate href="{{ route('dashboard') }}" aria-label="Inicio"><x-application-mark class="w-14" /></a>
        <div class="flex items-center gap-4 poppins-semibold sm:gap-5">
            <a href="{{ route('profile.show') }}" class="text-sm hover:underline aria-[current=page]:underline decoration-[var(--orange)] decoration-2 underline-offset-8" @if(request()->routeIs('profile.show')) aria-current="page" @endif>Mi perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex min-h-11 items-center gap-1.5 text-sm text-a2blue hover:underline" aria-label="Cerrar sesión">
                    <span class="hidden sm:inline">Cerrar sesión</span>
                    <svg viewBox="0 0 24 24" class="size-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3H4v18h6m-1-9h13m-5-5 5 5-5 5"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</nav>
