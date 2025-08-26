<?php

namespace App\Filament\Admin\Resources\ReponseFormulaires;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\ReponseFormulaires\Pages\CreateReponseFormulaire;
use App\Filament\Admin\Resources\ReponseFormulaires\Pages\EditReponseFormulaire;
use App\Filament\Admin\Resources\ReponseFormulaires\Pages\ListReponseFormulaires;
use App\Filament\Admin\Resources\ReponseFormulaires\Pages\ViewReponseFormulaire;
use App\Filament\Admin\Resources\ReponseFormulaires\Schemas\ReponseFormulaireForm;
use App\Filament\Admin\Resources\ReponseFormulaires\Schemas\ReponseFormulaireInfolist;
use App\Filament\Admin\Resources\ReponseFormulaires\Tables\ReponseFormulairesTable;
use App\Models\ReponseFormulaire;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReponseFormulaireResource extends Resource
{
    protected static ?string $model = ReponseFormulaire::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup  = NavigationGroup::Saes;

    public static function form(Schema $schema): Schema
    {
        return ReponseFormulaireForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReponseFormulaireInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReponseFormulairesTable::configure($table);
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
            'index' => ListReponseFormulaires::route('/'),
            'create' => CreateReponseFormulaire::route('/create'),
            'view' => ViewReponseFormulaire::route('/{record}'),
            'edit' => EditReponseFormulaire::route('/{record}/edit'),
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
