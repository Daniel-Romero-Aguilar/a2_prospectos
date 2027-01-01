<section class="flex flex-col gap-5 sm:gap-6" wire:init="loadProspects" x-data
    x-on:prospects-page-changed.window="$el.scrollIntoView({ block: 'start' })">
    <h1 class="montserrat-bold text-2xl leading-tight">Prospectos</h1>

    @if (!$ready)
        <p class="rounded-xl border border-slate-200 bg-white p-4 text-sm shadow-sm" role="status">Cargando prospectos…</p>
    @elseif ($prospects === null)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 text-sm shadow-sm" role="alert">
            <p class="text-sm">No se pudieron cargar los prospectos.</p>
            <button type="button" class="poppins-semibold text-a2blue underline disabled:opacity-50"
                wire:click="loadProspects" wire:loading.attr="disabled">Reintentar</button>
        </div>
    @else
        <div class="flex flex-col gap-4 sm:gap-5" wire:loading.class="opacity-50">
            @forelse ($prospects as $prospect)
                <x-prospect-card :prospect="$prospect" wire:key="prospect-{{ $prospect['domain'] }}" />
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-4 text-sm shadow-sm">No hay prospectos en esta página.</p>
            @endforelse
        </div>
    @endif

    @if ($ready && ($prospects !== null || $offset > 0))
        <nav aria-label="Paginación de prospectos"
            class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4 text-sm">
            <span class="text-slate-600" role="status" wire:loading.remove>Página {{ $page }}</span>
            <span class="text-slate-600" role="status" wire:loading>Cargando…</span>
            <div class="flex gap-2">
                <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($offset === 0)
                    class="min-h-10 rounded-lg border border-slate-300 bg-white px-3 py-2 poppins-semibold text-a2blue enabled:hover:bg-slate-50 disabled:opacity-50">
                    Anterior
                </button>
                <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled($nextOffset === null)
                    class="min-h-10 rounded-lg a2blue-bg px-3 py-2 poppins-semibold text-white enabled:hover:opacity-90 disabled:opacity-50">
                    Siguiente
                </button>
            </div>
        </nav>
    @endif
</section>
