<?php

namespace App\Filament\Sae\Resources\AccompagnementActifs;

use App\Filament\Sae\Resources\AccompagnementActifs\Pages\EditAccompagnementActif;
use App\Filament\Sae\Resources\AccompagnementActifs\Pages\ListAccompagnementActifs;
use App\Filament\Sae\Resources\AccompagnementActifs\Pages\ViewAccompagnementActif;
use App\Filament\Sae\Resources\AccompagnementActifs\Schemas\AccompagnementActifForm;
use App\Filament\Sae\Resources\AccompagnementActifs\Schemas\AccompagnementActifInfolist;
use App\Filament\Sae\Resources\AccompagnementActifs\Tables\AccompagnementActifsTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\AccompagnementActif;
use App\Services\AuthServices;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AccompagnementActifResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = AccompagnementActif::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Gestion de projets';

    public static function form(Schema $schema): Schema
    {
        return AccompagnementActifForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AccompagnementActifInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AccompagnementActifsTable::configure($table);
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
            'index' => ListAccompagnementActifs::route('/'),
            //            'create' => CreateAccompagnementActif::route('/create'),
            'view' => ViewAccompagnementActif::route('/{record}'),
            'edit' => EditAccompagnementActif::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereBelongsTo(AuthServices::AuthUserSae(), 'sae');
    }
}
