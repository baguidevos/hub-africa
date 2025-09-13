<?php

namespace App\Filament\Resources\DocumentSaes;

use App\Filament\Resources\DocumentSaes\Pages\CreateDocumentsSae;
use App\Filament\Resources\DocumentSaes\Pages\EditDocumentsSae;
use App\Filament\Resources\DocumentSaes\Pages\ListDocumentsSaes;
use App\Filament\Resources\DocumentSaes\Pages\ViewDocumentsSae;
use App\Filament\Resources\DocumentSaes\Schemas\DocumentsSaeForm;
use App\Filament\Resources\DocumentSaes\Schemas\DocumentsSaeInfolist;
use App\Filament\Resources\DocumentSaes\Tables\DocumentsSaesTable;
use App\Models\DocumentsSae;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class DocumentsSaeResource extends Resource
{
    protected static ?string $model = DocumentsSae::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;
    protected static string | UnitEnum | null $navigationGroup = 'Documentation';
    protected static ?string $navigationLabel = "Documents";

       public static function canAccess(): bool
    {
        return !Auth::guest();
    }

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
//            'create' => CreateDocumentsSae::route('/create'),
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
