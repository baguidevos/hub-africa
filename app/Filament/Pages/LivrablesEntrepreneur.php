<?php

namespace App\Filament\Pages;

use App\Filament\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Filament\Resources\Projets\ProjetResource;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Projet;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Infolists\Components\IconEntry;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Size;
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

class LivrablesEntrepreneur extends Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;
    use AccessResourceTrait;


    protected ?string $heading = "Livrables des projets";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;
    protected static ?string $slug = "livrable-entrepreneur";
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::OutlinedFolderOpen;
    protected static string | \UnitEnum | null $navigationGroup = "Documentation";



    protected string $view = 'livewire.projet.data-group';

    public function table(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->query(fn(): Builder => Projet::query()
                ->whereAttachedTo(Auth::user()->sae, 'saes'))
            ->columns([
                Stack::make([
//                   Grid::make(2)->extraAttributes(['class' => 'gap-0'])
//                    ->schema([
                    IconColumn::make('nom_du_projet')
                        ->url(fn($record) =>
                        ProjetResource::getUrl('datagroup',
                            ['record' => $record],
                            panel: filament()->getPanel('saes')->getId()))
                        ->icon(Heroicon::Folder)
                        ->size(IconSize::TwoExtraLarge)->alignCenter(),
                    TextColumn::make('nom_du_projet')
                        ->url(fn($record) =>
                        ProjetResource::getUrl('datagroup',
                            ['record' => $record],
                            panel: filament()->getPanel('saes')->getId()))
                        ->alignCenter(),
//                    ])
                ])
            ])
            ->contentGrid(['xs' => 2, 'md' => 4, 'lg' => 6])
            ->filters([
                //
            ])
             ->emptyStateHeading('Aucun document de projet à ce jour')
            ->emptyStateDescription("Veuillez accepter un projet !")
             ->emptyStateActions([
                Action::make('acceptation')
                ->label('Voir les demandes')
                ->url(fn()=> DemandeAccompagnementResource::getUrl())
            ])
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
