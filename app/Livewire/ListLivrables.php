<?php

namespace App\Livewire;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use App\Models\LivrableProjet;
use App\Models\Projet;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;

class ListLivrables extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    public Projet $projet;

    public function mount(Projet $projet): void
    {
        $this->projet = $projet;
    }

    public function table(Table $table): Table
    {
        return LivrableProjetsTable::configure($table)
            ->query(
                LivrableProjet::query()->where('projet_id', $this->projet->id)
            );
    }

    public function render()
    {
        return view('livewire.list-livrables');
    }
}
