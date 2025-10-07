<?php

namespace App\Filament\Entrepreneur\Resources\BusinessPlans;

use App\Filament\Entrepreneur\Resources\BusinessPlans\Pages\CreateBusinessPlan;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Pages\EditBusinessPlan;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Pages\ListBusinessPlans;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Pages\ViewBusinessPlan;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Schemas\BusinessPlanForm;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Schemas\BusinessPlanInfolist;
use App\Filament\Entrepreneur\Resources\BusinessPlans\Tables\BusinessPlansTable;
use App\Models\BusinessPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BusinessPlanResource extends Resource
{
    public static function canAccess(): bool
    {
        // return !auth()->guest();
        return false;
    }

    protected static ?string $model = BusinessPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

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
