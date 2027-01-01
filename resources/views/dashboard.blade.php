<x-app-layout>
    <div class="max-w-5xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
        @if ($showCompanies ?? false)
            <livewire:company-domains />
        @else
            <livewire:prospect-cards />
        @endif
    </div>
</x-app-layout>
