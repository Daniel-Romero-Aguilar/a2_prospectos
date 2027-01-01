<?php

namespace App\Livewire;

use App\ProspectosApi;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use RuntimeException;

class ProspectCards extends Component
{
    private const PAGE_SIZE = 10;

    #[Locked]
    public bool $ready = false;

    #[Locked]
    public int $offset = 0;

    #[Locked]
    public ?int $nextOffset = null;

    public function loadProspects(): void
    {
        $this->ready = true;
    }

    public function nextPage(): void
    {
        if ($this->nextOffset !== null) {
            $this->offset = $this->nextOffset;
            $this->dispatch('prospects-page-changed');
        }
    }

    public function previousPage(): void
    {
        if ($this->offset > 0) {
            $this->offset = max(0, $this->offset - self::PAGE_SIZE);
            $this->dispatch('prospects-page-changed');
        }
    }

    public function render(): View
    {
        $prospects = null;

        if ($this->ready) {
            $this->nextOffset = null;

            try {
                $response = app(ProspectosApi::class)->prospects(self::PAGE_SIZE, $this->offset);
                $prospects = $response['data'] ?? null;
                $nextOffset = $response['next_offset'] ?? null;

                if (is_array($prospects) && ($response['has_more'] ?? false) && is_int($nextOffset) && $nextOffset > $this->offset) {
                    $this->nextOffset = $nextOffset;
                }
            } catch (RuntimeException) {
                $prospects = null;
            }
        }

        return view('livewire.prospect-cards', [
            'prospects' => is_array($prospects) ? $prospects : null,
            'page' => intdiv($this->offset, self::PAGE_SIZE) + 1,
        ]);
    }
}
