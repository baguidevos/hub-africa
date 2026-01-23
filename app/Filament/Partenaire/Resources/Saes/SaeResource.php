<?php

namespace App\Filament\Partenaire\Resources\Saes;

use App\Filament\Partenaire\Resources\Saes\Pages\CreateSae;
use App\Filament\Partenaire\Resources\Saes\Pages\EditSae;
use App\Filament\Partenaire\Resources\Saes\Pages\ListSaes;
use App\Filament\Partenaire\Resources\Saes\Pages\ViewSae;
use App\Filament\Partenaire\Resources\Saes\Pages\SaeDocuments;
use App\Filament\Partenaire\Resources\Saes\Schemas\SaeForm;
use App\Filament\Partenaire\Resources\Saes\Schemas\SaeInfolist;
use App\Filament\Partenaire\Resources\Saes\Tables\SaesTable;
use App\Models\Sae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SaeResource extends Resource
{
    protected static ?string $model = Sae::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;
    protected static string|\UnitEnum|null $navigationGroup = 'Ressources';
    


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
            'documents' => SaeDocuments::route('/{record}/documents'),
        ];
    }
}
