<?php

namespace App\Filament\Admin\Resources\Projets;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Projets\Pages\CreateProjet;
use App\Filament\Admin\Resources\Projets\Pages\DetailLivrablesProjet;
use App\Filament\Admin\Resources\Projets\Pages\EditProjet;
use App\Filament\Admin\Resources\Projets\Pages\ListProjets;
use App\Filament\Admin\Resources\Projets\Pages\ViewProjet;
use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Admin\Resources\Projets\Schemas\ProjetInfolist;
use App\Filament\Admin\Resources\Projets\Tables\ProjetsTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Projet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProjetResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = Projet::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Entrepreneur;

    // protected static ?string $recordTitleAttribute = 'odd';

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
            'livrables' => DetailLivrablesProjet::route('/{record}/livrables'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
