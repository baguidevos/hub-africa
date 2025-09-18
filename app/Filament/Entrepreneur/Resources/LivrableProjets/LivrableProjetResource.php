<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\CreateLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\EditLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\ListLivrableProjets;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\ViewLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetForm;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetInfolist;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LivrableProjetResource extends Resource
{
    protected static ?string $model = \App\Models\LivrableProjet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titre_livrable';

    public static function canAccess(): bool
    {
        return !\Auth::guard('entrepreneur')->guest();
    }

    public static function form(Schema $schema): Schema
    {
        return LivrableProjetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LivrableProjetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LivrableProjetsTable::configure($table);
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
            'index' => ListLivrableProjets::route('/'),
            'create' => CreateLivrableProjet::route('/create'),
            'view' => ViewLivrableProjet::route('/{record}'),
            'edit' => EditLivrableProjet::route('/{record}/edit'),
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
