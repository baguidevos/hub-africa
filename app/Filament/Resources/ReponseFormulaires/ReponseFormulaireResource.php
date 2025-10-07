<?php

namespace App\Filament\Resources\ReponseFormulaires;

use App\Filament\Resources\ReponseFormulaires\Pages\CreateReponseFormulaire;
use App\Filament\Resources\ReponseFormulaires\Pages\EditReponseFormulaire;
use App\Filament\Resources\ReponseFormulaires\Pages\ListReponseFormulaires;
use App\Filament\Resources\ReponseFormulaires\Pages\ViewReponseFormulaire;
use App\Filament\Resources\ReponseFormulaires\Schemas\ReponseFormulaireForm;
use App\Filament\Resources\ReponseFormulaires\Schemas\ReponseFormulaireInfolist;
use App\Filament\Resources\ReponseFormulaires\Tables\ReponseFormulairesTable;
use App\Models\ReponseFormulaire;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class ReponseFormulaireResource extends Resource
{
    protected static ?string $model = ReponseFormulaire::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string | \UnitEnum | null $navigationGroup = 'Appels a candidature';


    public static function canAccess(): bool
    {
        return !Auth::guest();
    }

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
