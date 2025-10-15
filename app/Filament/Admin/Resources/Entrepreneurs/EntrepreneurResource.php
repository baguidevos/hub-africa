<?php
namespace App\Filament\Admin\Resources\Entrepreneurs;


use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Entrepreneurs\Pages\CreateEntrepreneur;
use App\Filament\Admin\Resources\Entrepreneurs\Pages\EditEntrepreneur;
use App\Filament\Admin\Resources\Entrepreneurs\Pages\ListEntrepreneurs;
use App\Filament\Admin\Resources\Entrepreneurs\Pages\ViewEntrepreneur;
use App\Filament\Admin\Resources\Entrepreneurs\Schemas\EntrepreneurForm;
use App\Filament\Admin\Resources\Entrepreneurs\Schemas\EntrepreneurInfolist;
use App\Filament\Admin\Resources\Entrepreneurs\Tables\EntrepreneursTable;
use App\Models\Entrepreneur;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class EntrepreneurResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Entrepreneur::class;

//    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string | \UnitEnum | null $navigationGroup = NavigationGroup::Entrepreneur;


    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return EntrepreneurForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EntrepreneurInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntrepreneursTable::configure($table);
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
            'index' => ListEntrepreneurs::route('/'),
            'create' => CreateEntrepreneur::route('/create'),
            'view' => ViewEntrepreneur::route('/{record}'),
            'edit' => EditEntrepreneur::route('/{record}/edit'),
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
