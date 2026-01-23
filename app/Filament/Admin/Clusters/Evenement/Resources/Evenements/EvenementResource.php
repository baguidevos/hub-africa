<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Evenements;

use App\Filament\Admin\Clusters\Evenement\EvenementCluster;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Pages\EditEvenement;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Pages\ListEvenements;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Pages\ViewEvenement;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Schemas\EvenementForm;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Schemas\EvenementInfolist;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Tables\EvenementsTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Evenement as ModelsEvenement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EvenementResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = ModelsEvenement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BugAnt;

    protected static ?string $cluster = EvenementCluster::class;

    protected static ?int $navigationSort = -2;


    protected static ?string $recordTitleAttribute = 'titre';

    public static function form(Schema $schema): Schema
    {
        return EvenementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EvenementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EvenementsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Sae\Clusters\Evenement\Resources\Evenements\RelationManagers\ActiviteRelationManager::class,
            \App\Filament\Sae\Clusters\Evenement\Resources\Evenements\RelationManagers\ParticipantRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvenements::route('/'),
            // 'create' => CreateEvenement::route('/create'),
            'view' => ViewEvenement::route('/{record}'),
            'edit' => EditEvenement::route('/{record}/edit'),
        ];
    }


}
