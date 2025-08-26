<?php

namespace App\Filament\Admin\Resources\Formulaires;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Formulaires\Pages\CreateFormulaire;
use App\Filament\Admin\Resources\Formulaires\Pages\EditFormulaire;
use App\Filament\Admin\Resources\Formulaires\Pages\ListFormulaires;
use App\Filament\Admin\Resources\Formulaires\Pages\ViewFormulaire;
use App\Filament\Admin\Resources\Formulaires\Schemas\FormulaireForm;
use App\Filament\Admin\Resources\Formulaires\Schemas\FormulaireInfolist;
use App\Filament\Admin\Resources\Formulaires\Tables\FormulairesTable;
use App\Models\Formulaire;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FormulaireResource extends Resource
{
    protected static ?string $model = Formulaire::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup  = NavigationGroup::Saes;

    protected static ?string $recordTitleAttribute = 'titre_formulaire';

    public static function form(Schema $schema): Schema
    {
        return FormulaireForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FormulaireInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FormulairesTable::configure($table);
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
            'index' => ListFormulaires::route('/'),
            'create' => CreateFormulaire::route('/create'),
            'view' => ViewFormulaire::route('/{record}'),
            'edit' => EditFormulaire::route('/{record}/edit'),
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
