<?php

namespace App\Filament\Partenaire\Resources\Entrepreneurs;

use App\Filament\Partenaire\Resources\Entrepreneurs\Pages\ListEntrepreneurs;
use App\Filament\Partenaire\Resources\Entrepreneurs\Pages\ViewEntrepreneur;
use App\Filament\Partenaire\Resources\Entrepreneurs\Schemas\EntrepreneurInfolist;
use App\Filament\Partenaire\Resources\Entrepreneurs\Tables\EntrepreneursTable;
use App\Models\Entrepreneur;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EntrepreneurResource extends Resource
{
    protected static ?string $model = Entrepreneur::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Ressources';

    protected static ?int $navigationSort = -20;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function infolist(Schema $schema): Schema
    {
        return EntrepreneurInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntrepreneursTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEntrepreneurs::route('/'),
            'view' => ViewEntrepreneur::route('/{record}'),
        ];
    }
}
