<section class="flex flex-col gap-6" wire:init="loadProspects" x-data
    x-on:prospects-page-changed.window="$el.scrollIntoView({ block: 'start' })">
    <h1 class="montserrat-bold text-2xl sm:text-3xl">Prospectos</h1>

    @if (!$ready)
        <p class="rounded-20 bg-white p-6 text-sm shadow-sm" role="status">Cargando prospectos…</p>
    @elseif ($prospects === null)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-20 bg-white p-6 text-sm shadow-sm" role="alert">
            <p>No se pudieron cargar los prospectos.</p>
            <button type="button" class="poppins-semibold text-a2blue underline disabled:opacity-50"
                wire:click="loadProspects" wire:loading.attr="disabled">Reintentar</button>
        </div>
    @else
        <div class="flex flex-col gap-4" wire:loading.class="opacity-50">
            @forelse ($prospects as $prospect)
                <x-prospect-card :prospect="$prospect" :expanded="$loop->first" wire:key="prospect-{{ $prospect['domain'] }}" />
            @empty
                <p class="rounded-20 bg-white p-6 text-sm shadow-sm">No hay prospectos en esta página.</p>
            @endforelse
        </div>
    @endif

    @if ($ready && ($prospects !== null || $offset > 0))
        <nav aria-label="Paginación de prospectos"
            class="flex flex-wrap items-center justify-between gap-3 rounded-20 bg-white px-4 py-4 text-sm shadow-sm sm:px-6">
            <span role="status" wire:loading.remove>Página {{ $page }}</span>
            <span role="status" wire:loading>Cargando…</span>
            <div class="flex gap-2">
                <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($offset === 0)
                    class="rounded-10 border border-slate-300 px-3 py-2 poppins-semibold text-a2blue enabled:hover:bg-slate-50 disabled:opacity-50">
                    Anterior
                </button>
                <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled($nextOffset === null)
                    class="rounded-10 a2blue-bg px-3 py-2 poppins-semibold text-white enabled:hover:opacity-90 disabled:opacity-50">
                    Siguiente
                </button>
            </div>
        </nav>
    @endif
</section>
