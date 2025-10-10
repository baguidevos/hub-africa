<?php

namespace App\Filament\Resources\TypeLivrableEntrepreneurs;

use App\Filament\Resources\TypeLivrableEntrepreneurs\Pages\CreateTypeLivrableEntrepreneur;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Pages\EditTypeLivrableEntrepreneur;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Pages\ListTypeLivrableEntrepreneurs;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Pages\ViewTypeLivrableEntrepreneur;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Schemas\TypeLivrableEntrepreneurForm;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Schemas\TypeLivrableEntrepreneurInfolist;
use App\Filament\Resources\TypeLivrableEntrepreneurs\Tables\TypeLivrableEntrepreneursTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use TypeLivrableEntrepreneur;

class TypeLivrableEntrepreneurResource extends Resource
{

    use AccessResourceTrait;

    protected static ?string $model = \App\Models\TypeLivrableEntrepreneur::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static string | \UnitEnum | null $navigationGroup = 'Documentation';

    protected static ?string $navigationLabel = "Type Livrable Entrepreneurs";


    protected static ?string $recordTitleAttribute = 'libelle';

    public static function form(Schema $schema): Schema
    {
        return TypeLivrableEntrepreneurForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TypeLivrableEntrepreneurInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TypeLivrableEntrepreneursTable::configure($table);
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
            'index' => ListTypeLivrableEntrepreneurs::route('/'),
//            'create' => CreateTypeLivrableEntrepreneur::route('/create'),
            'view' => ViewTypeLivrableEntrepreneur::route('/{record}'),
//            'edit' => EditTypeLivrableEntrepreneur::route('/{record}/edit'),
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
