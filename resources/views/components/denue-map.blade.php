@props(['sample'])

<section data-denue>
    <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
        <div>
            <p class="text-a2blue text-xs poppins-semibold tracking-widest uppercase mb-2">México · DENUE</p>
            <h1 class="montserrat-bold text-2xl sm:text-3xl">Mapa de establecimientos</h1>
        </div>
        <p class="text-sm text-gray">{{ count($sample['places']) }} establecimientos · {{ $sample['date'] }}</p>
    </div>

    <div class="grid lg:grid-cols-3 bg-white rounded-20 overflow-hidden shadow-sm">
        <div class="lg:col-span-2 relative bg-[#f3fafa] self-stretch flex flex-col justify-center">
            <div class="absolute top-3 right-3 z-10 flex gap-1">
                @foreach (['in' => ['+', 'Acercar'], 'out' => ['−', 'Alejar'], 'reset' => ['Ver todo', 'Ver todo México']] as $action => [$label, $description])
                    <button type="button" class="bg-white rounded-lg shadow-sm min-h-[38px] px-3 text-sm poppins-semibold hover:bg-slate-100" data-view="{{ $action }}" aria-label="{{ $description }}">{{ $label }}</button>
                @endforeach
            </div>
            <svg viewBox="0 0 960 640" class="block w-full mt-12 mb-3 touch-none select-none cursor-grab active:cursor-grabbing" aria-label="Mapa interactivo de México" data-map>
                <image href="{{ asset('mexico.svg') }}" width="960" height="640" />
                @foreach ($sample['places'] as $index => $place)
                    <circle data-point="{{ $index }}" cx="{{ ($place['longitude'] + 119) * 28 }}" cy="{{ (34 - $place['latitude']) * 30.5 }}"
                        r="10" stroke="white" stroke-width="3" fill="{{ $place['capital'] ? 'var(--lightorange)' : 'var(--a2blue)' }}"
                        class="cursor-pointer hover:brightness-75">
                        <title>{{ $place['name'] }} · {{ $place['state'] }}{{ $place['capital'] ? ' (aproximada)' : '' }}</title>
                    </circle>
                @endforeach
            </svg>
            <div class="flex flex-wrap gap-4 px-5 pb-4 text-xs text-gray">
                <span class="flex items-center gap-2"><span class="size-3 rounded-full a2blue-bg"></span>Coordenadas DENUE</span>
                <span class="flex items-center gap-2"><span class="size-3 rounded-full orange-bg"></span>Selección</span>
                @if (collect($sample['places'])->contains('capital', '!=', null))
                    <span class="flex items-center gap-2"><span class="size-3 rounded-full lightorange-bg"></span>Capital aproximada</span>
                @endif
            </div>
        </div>

        <div class="p-5 sm:p-7 min-w-0">
            <label for="state" class="block poppins-semibold text-sm mb-2">Entidad federativa</label>
            <select id="state" class="w-full rounded-10 border-slate-300 text-sm focus:ring-[var(--a2blue)] focus:border-[var(--a2blue)]">
                @foreach ($sample['places'] as $index => $place)
                    <option value="{{ $index }}">{{ $place['state'] }}</option>
                @endforeach
            </select>
            <div aria-live="polite">
                @foreach ($sample['places'] as $index => $place)
                    <article data-place="{{ $index }}" @if ($index !== 0) hidden @endif class="mt-5 break-words">
                        <h2 class="montserrat-bold text-xl">{{ $place['name'] }}</h2>
                        <p class="mt-2 text-sm text-gray">{{ $place['activity'] }}</p>
                        <hr class="my-5">
                        <h3 class="poppins-semibold text-sm">Ubicación</h3>
                        <p class="mt-2 text-sm text-gray">{{ $place['address'] }}</p>
                        <p class="text-sm text-gray">{{ str_replace(',', ', ', $place['location']) }}</p>
                        @if ($place['capital'])
                            <p class="mt-3 text-sm text-brown">Ubicación aproximada en {{ $place['capital'] }}, capital de la entidad. El DENUE no proporcionó coordenadas válidas.</p>
                        @endif
                        <p class="mt-3 text-xs text-gray">{{ number_format($place['latitude'], 5) }}, {{ number_format($place['longitude'], 5) }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $place['latitude'] }},{{ $place['longitude'] }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-5 !text-sm text-a2blue hover:underline">
                            {{ $place['capital'] ? 'Ver capital' : 'Ver en Google Maps' }} ↗
                        </a>
                    </article>
                @endforeach
            </div>
            <div class="flex justify-between gap-3 mt-5">
                <button type="button" data-step="-1" class="text-sm text-a2blue poppins-semibold">← Anterior</button>
                <button type="button" data-step="1" class="text-sm text-a2blue poppins-semibold">Siguiente →</button>
            </div>
        </div>
    </div>
    <p class="mt-4 text-xs text-gray">Fuente: INEGI, Directorio Estadístico Nacional de Unidades Económicas · Cartografía: Natural Earth</p>
</section>
