<?php

namespace App\Filament\Sae\Pages;

use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Projet;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Entrepreneurs extends Page implements HasActions, HasSchemas, HasTable
{
    use AccessResourceTrait;
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected ?string $heading = 'Entrepreneurs Accompagnés';

    protected static ?string $breadcrumb = 'Liste des entrepreneurs de votre SAE';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::User;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;

    protected static ?string $navigationLabel = 'Entrepreneurs Accompagnés';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion de projets';

    protected static ?string $slug = 'entrepreneurs-accompagnes';

    protected string $view = 'livewire.projet.data-group';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Projet::query()
                ->with(['entrepreneur', 'programmeAccompagnements'])
                ->whereAttachedTo(Auth::user()->sae, 'saes'))
            ->columns([
                TextColumn::make('entrepreneur.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Nom entrepreneur'),
                TextColumn::make('entrepreneur.prenom')
                    ->searchable()
                    ->sortable()
                    ->label('Prenom entrepreneur'),
                TextColumn::make('nom_du_projet')
                    ->searchable()
                    ->sortable()
                    ->label('Nom du projet'),
                TextColumn::make('entrepreneur.sae.nom_sae')
                    ->searchable(isIndividual: true)
                    ->label('Sae de provenance'),
            ])
            ->emptyStateHeading('Aucun programme d\'accompagnement à ce jour')
            ->emptyStateDescription('Veuillez lancer un programme !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn () => DemandeAccompagnementResource::getUrl()),
            ])
            ->contentGrid(['xs' => 2, 'md' => 4, 'lg' => 6])
            ->filters([
                //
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
