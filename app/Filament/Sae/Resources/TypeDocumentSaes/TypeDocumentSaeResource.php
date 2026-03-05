<?php

namespace App\Filament\Sae\Resources\TypeDocumentSaes;

use App\Filament\Sae\Resources\TypeDocumentSaes\Pages\CreateTypeDocumentSae;
use App\Filament\Sae\Resources\TypeDocumentSaes\Pages\EditTypeDocumentSae;
use App\Filament\Sae\Resources\TypeDocumentSaes\Pages\ListTypeDocumentSaes;
use App\Filament\Sae\Resources\TypeDocumentSaes\Pages\ViewTypeDocumentSae;
use App\Filament\Sae\Resources\TypeDocumentSaes\Schemas\TypeDocumentSaeForm;
use App\Filament\Sae\Resources\TypeDocumentSaes\Schemas\TypeDocumentSaeInfolist;
use App\Filament\Sae\Resources\TypeDocumentSaes\Tables\TypeDocumentSaesTable;
use App\Models\TypeDocumentSae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TypeDocumentSaeResource extends Resource
{
    protected static ?string $model = TypeDocumentSae::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeEuropeAfrica;

    protected static string | \UnitEnum | null $navigationGroup = 'Documentation';

    protected static ?string $navigationLabel  = 'Vos Types de document';

    public static function canAccess(): bool
    {
        return !Auth::guest();
    }

    public static function form(Schema $schema): Schema
    {
        return TypeDocumentSaeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TypeDocumentSaeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TypeDocumentSaesTable::configure($table);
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
            'index' => ListTypeDocumentSaes::route('/'),
            'create' => CreateTypeDocumentSae::route('/create'),
            'view' => ViewTypeDocumentSae::route('/{record}'),
            'edit' => EditTypeDocumentSae::route('/{record}/edit'),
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
