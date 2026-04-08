<?php

namespace App\Filament\Admin\Resources\TypeLivrableEntrepreneurs;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages\CreateTypeLivrableEntrepreneur;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages\EditTypeLivrableEntrepreneur;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages\ListTypeLivrableEntrepreneurs;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages\ViewTypeLivrableEntrepreneur;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Schemas\TypeLivrableEntrepreneurForm;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Schemas\TypeLivrableEntrepreneurInfolist;
use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Tables\TypeLivrableEntrepreneursTable;
use App\Models\TypeLivrableEntrepreneur;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TypeLivrableEntrepreneurResource extends Resource
{
    protected static ?string $model = TypeLivrableEntrepreneur::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Paramètres;

    protected static ?string $recordTitleAttribute = 'libelle';

    public static function form(Schema $schema): Schema
    {
        return TypeLivrableEntrepreneurForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TypeLivrableEntrepreneurInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TypeLivrableEntrepreneursTable::configure($table);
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
            'index' => ListTypeLivrableEntrepreneurs::route('/'),
            'create' => CreateTypeLivrableEntrepreneur::route('/create'),
            'view' => ViewTypeLivrableEntrepreneur::route('/{record}'),
            'edit' => EditTypeLivrableEntrepreneur::route('/{record}/edit'),
        ];
    }
}
