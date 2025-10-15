<?php

namespace App\Filament\Admin\Resources\Cours;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Cours\Pages\CreateCour;
use App\Filament\Admin\Resources\Cours\Pages\EditCour;
use App\Filament\Admin\Resources\Cours\Pages\ListCours;
use App\Filament\Admin\Resources\Cours\Pages\ViewCour;
use App\Filament\Admin\Resources\Cours\Schemas\CourForm;
use App\Filament\Admin\Resources\Cours\Schemas\CourInfolist;
use App\Filament\Admin\Resources\Cours\Tables\CoursTable;
use App\Models\Cour;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CourResource extends Resource
{
    protected static ?string $model = Cour::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;
    protected static string|\UnitEnum|null $navigationGroup = 'Formations';


    protected static ?string $recordTitleAttribute = 'nom_du_cours';

    public static function form(Schema $schema): Schema
    {
        return CourForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoursTable::configure($table);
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
            'index' => ListCours::route('/'),
            'create' => CreateCour::route('/create'),
            'view' => ViewCour::route('/{record}'),
            'edit' => EditCour::route('/{record}/edit'),
        ];
    }
}
