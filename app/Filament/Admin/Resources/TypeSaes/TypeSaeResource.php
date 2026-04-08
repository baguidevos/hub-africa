<?php

namespace App\Filament\Admin\Resources\TypeSaes;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\TypeSaes\Pages\CreateTypeSae;
use App\Filament\Admin\Resources\TypeSaes\Pages\EditTypeSae;
use App\Filament\Admin\Resources\TypeSaes\Pages\ListTypeSaes;
use App\Filament\Admin\Resources\TypeSaes\Pages\ViewTypeSae;
use App\Filament\Admin\Resources\TypeSaes\Schemas\TypeSaeForm;
use App\Filament\Admin\Resources\TypeSaes\Schemas\TypeSaeInfolist;
use App\Filament\Admin\Resources\TypeSaes\Tables\TypeSaesTable;
use App\Models\TypeSae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TypeSaeResource extends Resource
{
    protected static ?string $model = TypeSae::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Paramètres;

    protected static ?string $recordTitleAttribute = 'libelle';

    public static function form(Schema $schema): Schema
    {
        return TypeSaeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TypeSaeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TypeSaesTable::configure($table);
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
            'index' => ListTypeSaes::route('/'),
            'create' => CreateTypeSae::route('/create'),
            'view' => ViewTypeSae::route('/{record}'),
            'edit' => EditTypeSae::route('/{record}/edit'),
        ];
    }
}
