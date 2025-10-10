<?php

namespace App\Livewire;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TypeSaeComponent extends Component
{
    public function getTypeSae()
    {
        $user = Auth::user();

        return $user->sae->typeSaes ?? collect(['Non défini']);
    }

    public function getPanelId()
    {
        return Filament::getCurrentPanel()->getId();
    }

    public function render()
    {
        return <<<'HTML'
        <div>
            {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
            @if($this->getPanelId() == 'saes' ||$this->getPanelId() == 'coachs')
            <div class="mb-4 font-bold">
                Type Sae
            </div>

            @else
            <div>
                <!-- f -->
            </div>
            @endif
            @foreach($this->getTypeSae() as $typeSae)

                 <x-filament::badge color="danger" size="lg">
                    {{ $typeSae->libelle }}
                </x-filament::badge>
            @endforeach

        </div>
        HTML;
    }
}
