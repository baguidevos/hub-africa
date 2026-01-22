<?php

namespace App\Filament\Partenaire\Resources\seas;

use App\Filament\Partenaire\Resources\seas\Pages\Createsea;
use App\Filament\Partenaire\Resources\seas\Pages\Editsea;
use App\Filament\Partenaire\Resources\seas\Pages\Listseas;
use App\Filament\Partenaire\Resources\seas\Pages\Viewsea;
use App\Filament\Partenaire\Resources\seas\Schemas\seaForm;
use App\Filament\Partenaire\Resources\seas\Schemas\seaInfolist;
use App\Filament\Partenaire\Resources\seas\Tables\seasTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use sea;

class seaResource extends Resource
{
    protected static ?string $model = sea::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return seaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return seaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return seasTable::configure($table);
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
            'index' => Listseas::route('/'),
            'create' => Createsea::route('/create'),
            'view' => Viewsea::route('/{record}'),
            'edit' => Editsea::route('/{record}/edit'),
        ];
    }
}
