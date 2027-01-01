<x-app-layout>
    <div @class(['mx-auto px-4 py-6 sm:px-6 sm:py-8', 'max-w-5xl' => $showCompanies ?? false, 'max-w-4xl' => !($showCompanies ?? false)])>
        @if ($showCompanies ?? false)
            <livewire:company-domains />
        @else
            <livewire:prospect-cards />
        @endif
    </div>
</x-app-layout>
