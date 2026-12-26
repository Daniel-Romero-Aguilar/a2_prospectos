<?php

namespace App\Livewire;

use App\Console\Commands\ImportDenue;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class DenuePanel extends Component
{
    #[Locked]
    public bool $waiting = true;

    public function refreshMap(): void
    {
        $this->waiting = Artisan::call('denue:importar', ['--if-due' => true]) === ImportDenue::BUSY;
    }

    public function render(): View
    {
        return view('livewire.denue-panel', [
            'sample' => ImportDenue::snapshot(),
            'due' => ImportDenue::isDue(),
        ]);
    }
}
