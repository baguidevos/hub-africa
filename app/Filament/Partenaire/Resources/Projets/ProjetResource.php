<?php

namespace App\Filament\Partenaire\Resources\Projets;

use App\Filament\Partenaire\Resources\Projets\Pages\CreateProjet;
use App\Filament\Partenaire\Resources\Projets\Pages\EditProjet;
use App\Filament\Partenaire\Resources\Projets\Pages\ListProjets;
use App\Filament\Partenaire\Resources\Projets\Pages\ProjetLivrables;
use App\Filament\Partenaire\Resources\Projets\Pages\ViewProjet;
use App\Filament\Partenaire\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Partenaire\Resources\Projets\Schemas\ProjetInfolist;
use App\Filament\Partenaire\Resources\Projets\Tables\ProjetsTable;
use App\Models\Projet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjetResource extends Resource
{
    protected static ?string $model = Projet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;
    protected static string|\UnitEnum|null $navigationGroup = 'Ressources';


    public static function form(Schema $schema): Schema
    {
        return ProjetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjetsTable::configure($table);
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
            'index' => ListProjets::route('/'),
            'create' => CreateProjet::route('/create'),
            'view' => ViewProjet::route('/{record}'),
            'edit' => EditProjet::route('/{record}/edit'),
            'livrables' => ProjetLivrables::route('/{record}/livrables'),
        ];
    }
}
