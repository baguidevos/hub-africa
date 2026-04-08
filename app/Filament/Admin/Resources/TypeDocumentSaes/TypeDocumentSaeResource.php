<?php

namespace App\Filament\Admin\Resources\TypeDocumentSaes;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\TypeDocumentSaes\Pages\CreateTypeDocumentSae;
use App\Filament\Admin\Resources\TypeDocumentSaes\Pages\EditTypeDocumentSae;
use App\Filament\Admin\Resources\TypeDocumentSaes\Pages\ListTypeDocumentSaes;
use App\Filament\Admin\Resources\TypeDocumentSaes\Pages\ViewTypeDocumentSae;
use App\Filament\Admin\Resources\TypeDocumentSaes\Schemas\TypeDocumentSaeForm;
use App\Filament\Admin\Resources\TypeDocumentSaes\Schemas\TypeDocumentSaeInfolist;
use App\Filament\Admin\Resources\TypeDocumentSaes\Tables\TypeDocumentSaesTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\TypeDocumentSae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TypeDocumentSaeResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = TypeDocumentSae::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Paramètres;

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
