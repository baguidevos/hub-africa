<?php

namespace App\Filament\Admin\Resources\LivrableProjets;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\LivrableProjets\Pages\CreateLivrableProjet;
use App\Filament\Admin\Resources\LivrableProjets\Pages\EditLivrableProjet;
use App\Filament\Admin\Resources\LivrableProjets\Pages\ListLivrableProjets;
use App\Filament\Admin\Resources\LivrableProjets\Pages\ViewLivrableProjet;
use App\Filament\Admin\Resources\LivrableProjets\Schemas\LivrableProjetForm;
use App\Filament\Admin\Resources\LivrableProjets\Schemas\LivrableProjetInfolist;
use App\Filament\Admin\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use App\Models\LivrableProjet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class LivrableProjetResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = LivrableProjet::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
protected static string | UnitEnum | null $navigationGroup = NavigationGroup::Entrepreneur;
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
