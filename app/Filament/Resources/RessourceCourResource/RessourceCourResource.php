<?php

namespace App\Filament\Resources\RessourceCourResource;

use App\Filament\Resources\RessourceCourResource\Schemas\RessourceCourForm;
use App\Filament\Resources\RessourceCourResource\Tables\RessourceCoursTable;
use App\Models\RessourceCour;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RessourceCourResource extends Resource
{
    protected static ?string $model = RessourceCour::class;

    protected static ?string $slug = 'ressource-cours';

    protected static string | UnitEnum | null $navigationGroup = 'Formations';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Share;

    public static function form(Schema $schema): Schema
    {
        return RessourceCourForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RessourceCoursTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRessourceCours::route('/'),
            'create' => Pages\CreateRessourceCour::route('/create'),
//            'edit' => Pages\EditRessourceCour::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
