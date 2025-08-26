<?php

namespace App\Filament\Admin\Resources\Personas;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Personas\Pages\CreatePersona;
use App\Filament\Admin\Resources\Personas\Pages\EditPersona;
use App\Filament\Admin\Resources\Personas\Pages\ListPersonas;
use App\Filament\Admin\Resources\Personas\Pages\ViewPersona;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaForm;
use App\Filament\Admin\Resources\Personas\Schemas\PersonaInfolist;
use App\Filament\Admin\Resources\Personas\Tables\PersonasTable;
use App\Models\Persona;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PersonaResource extends Resource
{
    protected static ?string $model = Persona::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

protected static string | UnitEnum | null $navigationGroup = NavigationGroup::Paramètres;
    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return PersonaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PersonaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PersonasTable::configure($table);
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
            'index' => ListPersonas::route('/'),
            'create' => CreatePersona::route('/create'),
            'view' => ViewPersona::route('/{record}'),
            'edit' => EditPersona::route('/{record}/edit'),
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
