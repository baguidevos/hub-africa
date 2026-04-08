<?php

namespace App\Filament\Admin\Resources\Saes;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Saes\Pages\CreateSae;
use App\Filament\Admin\Resources\Saes\Pages\EditSae;
use App\Filament\Admin\Resources\Saes\Pages\ListSaes;
use App\Filament\Admin\Resources\Saes\Pages\ViewSae;
use App\Filament\Admin\Resources\Saes\Schemas\SaeForm;
use App\Filament\Admin\Resources\Saes\Schemas\SaeInfolist;
use App\Filament\Admin\Resources\Saes\Tables\SaesTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Sae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SaeResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = Sae::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Saes;

    protected static ?string $recordTitleAttribute = 'nom_sae';

    public static function form(Schema $schema): Schema
    {
        return SaeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SaeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaesTable::configure($table);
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
            'index' => ListSaes::route('/'),
            'create' => CreateSae::route('/create'),
            'view' => ViewSae::route('/{record}'),
            'edit' => EditSae::route('/{record}/edit'),
        ];
    }
}
