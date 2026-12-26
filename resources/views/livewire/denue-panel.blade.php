<div @if ($due) wire:init="refreshMap" @endif>
    @if (!empty($sample['places']))
        <denue-map class="block" wire:key="map-{{ $sample['period'] }}" wire:ignore>
            <x-denue-map :sample="$sample" />
        </denue-map>
    @else
        <section class="bg-white rounded-20 shadow-sm p-6 text-sm" role="status">
            <h1 class="montserrat-bold text-2xl mb-3">Mapa de establecimientos</h1>
            @if ($waiting)
                <p wire:poll.5s="refreshMap">Consultando el DENUE…</p>
            @else
                <p>El mapa todavía no está disponible. Volveremos a consultar el DENUE en unos minutos.</p>
                <span wire:poll.600s="refreshMap"></span>
            @endif
        </section>
    @endif
</div>
