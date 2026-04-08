<?php

namespace App\Filament\Admin\Resources\DocumentsSaes;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\DocumentsSaes\Pages\CreateDocumentsSae;
use App\Filament\Admin\Resources\DocumentsSaes\Pages\EditDocumentsSae;
use App\Filament\Admin\Resources\DocumentsSaes\Pages\ListDocumentsSaes;
use App\Filament\Admin\Resources\DocumentsSaes\Pages\ViewDocumentsSae;
use App\Filament\Admin\Resources\DocumentsSaes\Schemas\DocumentsSaeForm;
use App\Filament\Admin\Resources\DocumentsSaes\Schemas\DocumentsSaeInfolist;
use App\Filament\Admin\Resources\DocumentsSaes\Tables\DocumentsSaesTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\DocumentsSae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentsSaeResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = DocumentsSae::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = NavigationGroup::Saes;

    public static function form(Schema $schema): Schema
    {
        return DocumentsSaeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DocumentsSaeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentsSaesTable::configure($table);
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
            'index' => ListDocumentsSaes::route('/'),
            'create' => CreateDocumentsSae::route('/create'),
            'view' => ViewDocumentsSae::route('/{record}'),
            'edit' => EditDocumentsSae::route('/{record}/edit'),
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
