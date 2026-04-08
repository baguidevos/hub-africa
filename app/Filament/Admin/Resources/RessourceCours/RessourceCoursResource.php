<?php

namespace App\Filament\Admin\Resources\RessourceCours;

use App\Filament\Admin\Resources\RessourceCours\Pages\CreateRessourceCours;
use App\Filament\Admin\Resources\RessourceCours\Pages\EditRessourceCours;
use App\Filament\Admin\Resources\RessourceCours\Pages\ListRessourceCours;
use App\Filament\Admin\Resources\RessourceCours\Pages\ViewRessourceCours;
use App\Filament\Admin\Resources\RessourceCours\Schemas\RessourceCoursForm;
use App\Filament\Admin\Resources\RessourceCours\Schemas\RessourceCoursInfolist;
use App\Filament\Admin\Resources\RessourceCours\Tables\RessourceCoursTable;
use App\Models\RessourceCour;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RessourceCoursResource extends Resource
{
    protected static ?string $model = RessourceCour::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Server;

    protected static string|\UnitEnum|null $navigationGroup = 'Formations';

    public static function form(Schema $schema): Schema
    {
        return RessourceCoursForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RessourceCoursInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RessourceCoursTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRessourceCours::route('/'),
            'create' => CreateRessourceCours::route('/create'),
            'view' => ViewRessourceCours::route('/{record}'),
            //            'edit' => EditRessourceCours::route('/{record}/edit'),
        ];
    }
}
