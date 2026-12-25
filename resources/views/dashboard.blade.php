<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @php($sample = Storage::disk('local')->json('denue.json'))

        @if (!empty($sample['places']))
            <x-denue-map :sample="$sample" />
        @else
            <x-welcome />
            <p class="mt-5 text-sm text-gray">Para cargar el mapa, ejecuta <code>php artisan denue:importar</code> en el servidor.</p>
        @endif
    </div>
</x-app-layout>
