<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-7 sm:px-6 sm:py-9">
        @if ($showCompanies ?? false)
            <livewire:company-domains />
        @else
            <livewire:prospect-cards />
        @endif
    </div>
</x-app-layout>
