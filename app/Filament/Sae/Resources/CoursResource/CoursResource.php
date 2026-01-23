<?php

namespace App\Filament\Sae\Resources\CoursResource;

use App\Filament\Sae\Resources\CoursResource\Schemas\CourForm;
use App\Filament\Sae\Resources\CoursResource\Schemas\CourInfolist;
use App\Filament\Sae\Resources\CoursResource\Tables\CoursTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Cour;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CoursResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Cour::class;

    protected static ?string $slug = 'cours';

    protected static string | \UnitEnum | null $navigationGroup = 'Formations';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocument;

    public static function form(Schema $schema): Schema
    {
        return CourForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoursTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Sae\Resources\CoursResource\Pages\ListCours::route('/'),
            'create' => \App\Filament\Sae\Resources\CoursResource\Pages\CreateCours::route('/create'),
            'edit' => \App\Filament\Sae\Resources\CoursResource\Pages\EditCours::route('/{record}/edit'),
            'view' => \App\Filament\Sae\Resources\CoursResource\Pages\ViewCour::route('/{record}/view'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
