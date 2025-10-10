<?php

namespace App\Filament\Resources\CoursResource;

use App\Filament\Resources\CoursResource\Schemas\CourForm;
use App\Filament\Resources\CoursResource\Schemas\CourInfolist;
use App\Filament\Resources\CoursResource\Tables\CoursTable;
use App\Models\Cour;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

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
            'index' => Pages\ListCours::route('/'),
            'create' => Pages\CreateCours::route('/create'),
            'edit' => Pages\EditCours::route('/{record}/edit'),
            'view' => Pages\ViewCour::route('/{record}/view'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
