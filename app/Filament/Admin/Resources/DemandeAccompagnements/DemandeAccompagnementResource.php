<?php

namespace App\Filament\Admin\Resources\DemandeAccompagnements;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\DemandeAccompagnements\Pages\CreateDemandeAccompagnement;
use App\Filament\Admin\Resources\DemandeAccompagnements\Pages\EditDemandeAccompagnement;
use App\Filament\Admin\Resources\DemandeAccompagnements\Pages\ListDemandeAccompagnements;
use App\Filament\Admin\Resources\DemandeAccompagnements\Pages\ViewDemandeAccompagnement;
use App\Filament\Admin\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementForm;
use App\Filament\Admin\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementInfolist;
use App\Filament\Admin\Resources\DemandeAccompagnements\Tables\DemandeAccompagnementsTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\DemandeAccompagnement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DemandeAccompagnementResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = DemandeAccompagnement::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Saes;

    public static function form(Schema $schema): Schema
    {
        return DemandeAccompagnementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DemandeAccompagnementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DemandeAccompagnementsTable::configure($table);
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
            'index' => ListDemandeAccompagnements::route('/'),
            'create' => CreateDemandeAccompagnement::route('/create'),
            'view' => ViewDemandeAccompagnement::route('/{record}'),
            'edit' => EditDemandeAccompagnement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['entrepreneur', 'programmeAccompagnement']);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
