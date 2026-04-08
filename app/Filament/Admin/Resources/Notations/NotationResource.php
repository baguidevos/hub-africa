<?php

namespace App\Filament\Admin\Resources\Notations;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Notations\Pages\CreateNotation;
use App\Filament\Admin\Resources\Notations\Pages\EditNotation;
use App\Filament\Admin\Resources\Notations\Pages\ListNotations;
use App\Filament\Admin\Resources\Notations\Pages\ViewNotation;
use App\Filament\Admin\Resources\Notations\Schemas\NotationForm;
use App\Filament\Admin\Resources\Notations\Schemas\NotationInfolist;
use App\Filament\Admin\Resources\Notations\Tables\NotationsTable;
use App\Models\Notation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NotationResource extends Resource
{
    protected static ?string $model = Notation::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Saes;

    public static function form(Schema $schema): Schema
    {
        return NotationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NotationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NotationsTable::configure($table);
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
            'index' => ListNotations::route('/'),
            'create' => CreateNotation::route('/create'),
            'view' => ViewNotation::route('/{record}'),
            'edit' => EditNotation::route('/{record}/edit'),
        ];
    }
}
