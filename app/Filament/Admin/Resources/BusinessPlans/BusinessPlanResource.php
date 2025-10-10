<?php

namespace App\Filament\Admin\Resources\BusinessPlans;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\BusinessPlans\Pages\CreateBusinessPlan;
use App\Filament\Admin\Resources\BusinessPlans\Pages\EditBusinessPlan;
use App\Filament\Admin\Resources\BusinessPlans\Pages\ListBusinessPlans;
use App\Filament\Admin\Resources\BusinessPlans\Pages\ViewBusinessPlan;
use App\Filament\Admin\Resources\BusinessPlans\Schemas\BusinessPlanForm;
use App\Filament\Admin\Resources\BusinessPlans\Schemas\BusinessPlanInfolist;
use App\Filament\Admin\Resources\BusinessPlans\Tables\BusinessPlansTable;
use App\Models\BusinessPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class BusinessPlanResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = BusinessPlan::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentCurrencyDollar;
//    protected static ?string $navigationParentItem = 'Projets';
    protected static string | UnitEnum | null $navigationGroup = NavigationGroup::Entrepreneur;

    public static function form(Schema $schema): Schema
    {
        return BusinessPlanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BusinessPlanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusinessPlansTable::configure($table);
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
            'index' => ListBusinessPlans::route('/'),
            'create' => CreateBusinessPlan::route('/create'),
            'view' => ViewBusinessPlan::route('/{record}'),
            'edit' => EditBusinessPlan::route('/{record}/edit'),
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
