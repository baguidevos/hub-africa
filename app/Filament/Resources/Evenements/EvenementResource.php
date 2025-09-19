<?php

namespace App\Filament\Resources\Evenements;

use App\Filament\Resources\Evenements\Pages\CreateEvenement;
use App\Filament\Resources\Evenements\Pages\EditEvenement;
use App\Filament\Resources\Evenements\Pages\ListEvenements;
use App\Filament\Resources\Evenements\Pages\ViewEvenement;
use App\Filament\Resources\Evenements\Schemas\EvenementForm;
use App\Filament\Resources\Evenements\Schemas\EvenementInfolist;
use App\Filament\Resources\Evenements\Tables\EvenementsTable;
use App\Models\Evenement as ModelsEvenement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EvenementResource extends Resource
{
    protected static ?string $model = ModelsEvenement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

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
            RelationManagers\ActiviteRelationManager::class,
            RelationManagers\ParticipantRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvenements::route('/'),
            // 'create' => CreateEvenement::route('/create'),
            // 'view' => ViewEvenement::route('/{record}'),
            // 'edit' => EditEvenement::route('/{record}/edit'),
        ];
    }


}
