<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements;

use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Pages\CreateDemandeAccompagnement;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Pages\EditDemandeAccompagnement;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Pages\ListDemandeAccompagnements;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Pages\ViewDemandeAccompagnement;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementForm;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementInfolist;
use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Tables\DemandeAccompagnementsTable;
use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\DemandeAccompagnement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class DemandeAccompagnementResource extends Resource
{
    use AccessEntrepreneurResourceTrait;

    protected static ?string $model = DemandeAccompagnement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Envelope;


    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::EnvelopeOpen;

    protected static string | UnitEnum | null $navigationGroup = 'Projet';



    public static function form(Schema $schema): Schema
    {
        return DemandeAccompagnementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DemandeAccompagnementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DemandeAccompagnementsTable::configure($table);
    }

    //    public static function canAccess(): bool
    // {
    //     return !Auth::guest();
    // }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDemandeAccompagnements::route('/'),
            'create' => CreateDemandeAccompagnement::route('/create'),
            'view' => ViewDemandeAccompagnement::route('/{record}'),
            'edit' => EditDemandeAccompagnement::route('/{record}/edit'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['entrepreneur', 'programmeAccompagnement', 'notation'])
            ->where('entrepreneur_id', '=',Auth::guard('entrepreneur')->user()->id);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
