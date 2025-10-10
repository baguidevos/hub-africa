<?php

namespace App\Filament\Coachs\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Models\Projet;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Infolists\Components\IconEntry;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Pojet;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class Entrepreneurs extends Page implements HasActions, HasSchemas, HasTable
{
    use AccessResourceTrait;
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    protected ?string $heading = "Entrepreneurs";

    protected static string | BackedEnum | null $navigationIcon = Heroicon::UserGroup;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::OutlinedUser;


    protected string $view = 'livewire.projet.data-group';
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Projet::query()
                ->with(['entrepreneur','programmeAccompagnements'])
                ->whereAttachedTo(Auth::user(), 'users'))
            ->columns([
               TextColumn::make('entrepreneur.nom')
                ->searchable()
                ->sortable()
                ->label("Nom entrepreneur"),
               TextColumn::make('entrepreneur.prenom')
                ->searchable()
                ->sortable()
                ->label("Prenom entrepreneur"),
               TextColumn::make('nom_du_projet')
                ->searchable()
                ->sortable()
                ->label("Nom du projet"),
               TextColumn::make('entrepreneur.sae.nom_sae')
                ->searchable(isIndividual: true)
                ->label('Sae de provenance'),
            ])
            ->contentGrid(['xs' => 2, 'md' => 4, 'lg' => 6])
            ->filters([
                //
            ])
            ->emptyStateHeading('Aucun entrepreneur assigné')
            ->emptyStateDescription("Veuillez attendre une affectation d\'entrepreneur a suivre !")
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

}
