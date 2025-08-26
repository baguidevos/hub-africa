<?php

namespace App\Filament\Resources\Universites;

use App\Filament\Resources\Universites\Pages\CreateUniversite;
use App\Filament\Resources\Universites\Pages\EditUniversite;
use App\Filament\Resources\Universites\Pages\ListUniversites;
use App\Filament\Resources\Universites\Pages\ViewUniversite;
use App\Filament\Resources\Universites\Schemas\UniversiteForm;
use App\Filament\Resources\Universites\Schemas\UniversiteInfolist;
use App\Filament\Resources\Universites\Tables\UniversitesTable;
use App\Models\Universite;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UniversiteResource extends Resource
{
    protected static ?string $model = Universite::class;

    public static function canAccess(): bool
    {
        return !\Auth::guest();
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return UniversiteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UniversiteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UniversitesTable::configure($table);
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
            'index' => ListUniversites::route('/'),
            'create' => CreateUniversite::route('/create'),
            'view' => ViewUniversite::route('/{record}'),
            'edit' => EditUniversite::route('/{record}/edit'),
        ];
    }
}
