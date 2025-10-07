<?php

namespace App\Filament\Resources\Projets;

use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Resources\Projets\Pages;
use App\Filament\Resources\Projets\RelationManagers\ProgrammeAccompagnementsRelationManager;
use App\Filament\Resources\Projets\Schemas\ProjetInfolist;
use App\Filament\Resources\Projets\Tables\ProjetsTable;
use App\Models\Projet;
use App\Models\Sae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class ProjetResource extends Resource
{
    protected static ?string $model = Projet::class;

    protected static ?string $slug = 'projets';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static string | \UnitEnum | null $navigationGroup = 'Gestion de projets';


    public static function form(Schema $schema): Schema
    {
        return ProjetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjetsTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjetInfolist::configure($schema);
    }

    public static function canAccess(): bool
    {
        return !Auth::guest();
    }

    public static function getRelations(): array
    {
        return [
            ProgrammeAccompagnementsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjets::route('/'),
            'create' => Pages\CreateResponseProjet::route('/create'),
            'edit' => Pages\EditProjet::route('/{record}/edit'),
            'view' => Pages\ViewProjet::route('/{record}/view'),
            'datagroup' => Pages\DataGroupDetailProjet::route('/{record}/datagroup'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return static::getModel()::query()
        ->whereAttachedTo(Auth::user()->sae, 'saes')
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['entrepreneur']);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['entrepreneur.email'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $details = [];

        if ($record->entrepreneur) {
            $details['Entrepreneur'] = $record->entrepreneur->email;
        }

        return $details;
    }
}
