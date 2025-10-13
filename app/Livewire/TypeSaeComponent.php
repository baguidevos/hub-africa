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

        return $user->sae->typeSaes ?? collect([]);
    }

    public function getPanelId()
    {
        return Filament::getCurrentPanel()->getId();
    }

    public function render()
    {
        return <<<'HTML'


            <div>
                @if($this->getPanelId() === 'entrepreneur' || $this->getPanelId() === 'saes' || $this->getPanelId() ==='coachs' && auth()->guest())
                    <div>

                    </div>
                @endif

                @if($this->getPanelId() === 'admin' && auth()->check())
                    <div class="mb-4 font-bold">
                        <!-- Admin -->
                    </div>
                @endif

                @if(auth()->check() && ($this->getPanelId() === 'saes' || $this->getPanelId() === 'coachs' || $this->getPanelId() === 'entrepreneur'))


                        @foreach($this->getTypeSae() as $typeSae)

                            <x-filament::badge color="danger" size="lg">
                                {{ $typeSae->libelle }}
                            </x-filament::badge>
                        @endforeach

                @endif
            </div>

        HTML;
    }
}
