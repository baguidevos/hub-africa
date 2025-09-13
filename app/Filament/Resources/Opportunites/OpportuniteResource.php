<?php

namespace App\Filament\Resources\Opportunites;

use App\Filament\Resources\Opportunites\Pages\CreateOpportunite;
use App\Filament\Resources\Opportunites\Pages\EditOpportunite;
use App\Filament\Resources\Opportunites\Pages\ListOpportunites;
use App\Filament\Resources\Opportunites\Pages\ViewOpportunite;
use App\Filament\Resources\Opportunites\Schemas\OpportuniteForm;
use App\Filament\Resources\Opportunites\Schemas\OpportuniteInfolist;
use App\Filament\Resources\Opportunites\Tables\OpportunitesTable;
use App\Models\Opportunite;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class OpportuniteResource extends Resource
{
    protected static ?string $model = Opportunite::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titre';

       public static function canAccess(): bool
    {
        return !Auth::guest();
    }

    public static function form(Schema $schema): Schema
    {
        return OpportuniteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OpportuniteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OpportunitesTable::configure($table);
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
            'index' => ListOpportunites::route('/'),
            'create' => CreateOpportunite::route('/create'),
            'view' => ViewOpportunite::route('/{record}'),
            'edit' => EditOpportunite::route('/{record}/edit'),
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
