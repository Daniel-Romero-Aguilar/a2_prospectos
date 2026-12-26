<x-app-layout>
    @php($showCompanies = $showCompanies ?? false)
    <div class="max-w-6xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-6">
        <nav aria-label="Prospectos" class="grid grid-cols-2 lg:grid-cols-1 lg:w-56 shrink-0 self-stretch lg:self-start gap-1 p-2 bg-white rounded-20 shadow-sm text-sm poppins-semibold">
            <a href="{{ route('dashboard') }}" @unless($showCompanies) aria-current="page" @endunless
                class="flex items-center justify-center lg:justify-start gap-2 rounded-xl px-2 py-3 {{ !$showCompanies ? 'a2blue-bg text-white' : 'hover:bg-slate-50' }}">
                <svg class="size-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round">
                    <path d="M3 5l6-2 6 2 6-2v16l-6 2-6-2-6 2zM9 3v16M15 5v16"/>
                </svg>
                DENUE
            </a>
            <a href="{{ route('dashboard.companies') }}" @if($showCompanies) aria-current="page" @endif
                class="flex items-center justify-center lg:justify-start gap-2 rounded-xl px-2 py-3 {{ $showCompanies ? 'a2blue-bg text-white' : 'hover:bg-slate-50' }}">
                <svg class="size-5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round">
                    <path d="M4 21V3h11v18M15 9h5v12M2 21h20M7 7h2m1 0h2M7 11h2m1 0h2M7 15h2m1 0h2"/>
                </svg>
                Empresas vinculadas
            </a>
        </nav>

        <div class="flex-1 min-w-0">
            @if ($showCompanies)
                @include('company-domains')
            @else
                @php($sample = Storage::disk('local')->json('denue.json'))
                @if (!empty($sample['places']))
                    <x-denue-map :sample="$sample" />
                @else
                    <x-welcome />
                    <p class="mt-5 text-sm text-gray">Para cargar el mapa, ejecuta <code>php artisan denue:importar</code> en el servidor.</p>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
