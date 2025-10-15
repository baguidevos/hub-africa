<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs;


use App\Filament\Admin\Resources\AccompagnementActifs\Pages\CreateAccompagnementActif;
use App\Filament\Admin\Resources\AccompagnementActifs\Pages\EditAccompagnementActif;
use App\Filament\Admin\Resources\AccompagnementActifs\Pages\ListAccompagnementActifs;
use App\Filament\Admin\Resources\AccompagnementActifs\Pages\ViewAccompagnementActif;
use App\Filament\Admin\Resources\AccompagnementActifs\Schemas\AccompagnementActifForm;
use App\Filament\Admin\Resources\AccompagnementActifs\Schemas\AccompagnementActifInfolist;
use App\Filament\Admin\Resources\AccompagnementActifs\Tables\AccompagnementActifsTable;
use App\Models\AccompagnementActif;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AccompagnementActifResource extends Resource
{
    protected static ?string $model = AccompagnementActif::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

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
            'create' => CreateAccompagnementActif::route('/create'),
            'view' => ViewAccompagnementActif::route('/{record}'),
            'edit' => EditAccompagnementActif::route('/{record}/edit'),
        ];
    }
}
