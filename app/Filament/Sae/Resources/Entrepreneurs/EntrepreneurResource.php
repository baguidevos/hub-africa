<?php
namespace App\Filament\Sae\Resources\Entrepreneurs;


use App\Filament\Sae\Resources\Entrepreneurs\Pages\CreateEntrepreneur;
use App\Filament\Sae\Resources\Entrepreneurs\Pages\EditEntrepreneur;
use App\Filament\Sae\Resources\Entrepreneurs\Pages\ListEntrepreneurs;
use App\Filament\Sae\Resources\Entrepreneurs\Pages\ViewEntrepreneur;
use App\Filament\Sae\Resources\Entrepreneurs\Schemas\EntrepreneurForm;
use App\Filament\Sae\Resources\Entrepreneurs\Schemas\EntrepreneurInfolist;
use App\Filament\Sae\Resources\Entrepreneurs\Tables\EntrepreneursTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Entrepreneur;
use App\Services\AuthServices;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class EntrepreneurResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Entrepreneur::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $label = "Entrepreneur";

    protected static string | UnitEnum | null $navigationGroup = 'Structure';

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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereBelongsTo(AuthServices::AuthUserSae(), 'sae');
    }
}
