<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages\CreateProgrammeAccompagnement;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages\EditProgrammeAccompagnement;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages\ListProgrammeAccompagnements;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages\ViewProgrammeAccompagnement;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas\ProgrammeAccompagnementForm;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas\ProgrammeAccompagnementInfolist;
use App\Filament\Admin\Resources\ProgrammeAccompagnements\Tables\ProgrammeAccompagnementsTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\ProgrammeAccompagnement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProgrammeAccompagnementResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = ProgrammeAccompagnement::class;

    //    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Saes;

    public static function form(Schema $schema): Schema
    {
        return ProgrammeAccompagnementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProgrammeAccompagnementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgrammeAccompagnementsTable::configure($table);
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
            'index' => ListProgrammeAccompagnements::route('/'),
            'create' => CreateProgrammeAccompagnement::route('/create'),
            'view' => ViewProgrammeAccompagnement::route('/{record}'),
            'edit' => EditProgrammeAccompagnement::route('/{record}/edit'),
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
