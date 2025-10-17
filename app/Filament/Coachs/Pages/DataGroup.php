<?php

namespace App\Filament\Coachs\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Projet;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class DataGroup extends Page implements HasActions, HasSchemas, HasTable
{
    use AccessResourceTrait;
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected ?string $heading = 'Livrables des projets';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string | UnitEnum | null $navigationGroup = 'Gestion Projets';

    protected string $view = 'livewire.projet.data-group';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Projet::query()
                ->whereAttachedTo(Auth::user(), 'users'))
            ->columns([
                Stack::make([
                    //                   Grid::make(2)->extraAttributes(['class' => 'gap-0'])
                    //                    ->schema([
                    IconColumn::make('nom_du_projet')->url(fn ($record) => ProjetResource::getUrl('datagroup', ['record' => $record]))
                        ->icon(Heroicon::Folder)
                        ->size(IconSize::TwoExtraLarge)->alignCenter(),
                    TextColumn::make('nom_du_projet')
                        ->url(fn ($record) => ProjetResource::getUrl('datagroup', ['record' => $record]))
                        ->alignCenter(),
                    //                    ])
                ]),
            ])
            ->emptyStateHeading('Aucun document de projet')
            ->emptyStateDescription("Veuillez attendre une affectation d\'entrepreneur a suivre !")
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
