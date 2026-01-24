<?php

namespace App\Filament\Sae\Resources\DemandeAccompagnements;

use App\Filament\Sae\Resources\DemandeAccompagnements\Pages\CreateDemandeAccompagnement;
use App\Filament\Sae\Resources\DemandeAccompagnements\Pages\EditDemandeAccompagnement;
use App\Filament\Sae\Resources\DemandeAccompagnements\Pages\ListDemandeAccompagnements;
use App\Filament\Sae\Resources\DemandeAccompagnements\Pages\ViewDemandeAccompagnement;
use App\Filament\Sae\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementForm;
use App\Filament\Sae\Resources\DemandeAccompagnements\Schemas\DemandeAccompagnementInfolist;
use App\Filament\Sae\Resources\DemandeAccompagnements\Tables\DemandeAccompagnementsTable;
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
use LaraDumps\LaraDumps\Livewire\Attributes\Ds;

#[Ds()]
class DemandeAccompagnementResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = DemandeAccompagnement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::HandRaised;

    protected static string | \UnitEnum | null $navigationGroup = 'Appels a candidature';

  protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel  = "Demandes d'accompagnement";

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

     public static function canAccess(): bool
    {
        return !Auth::guest();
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
            'index' => ListDemandeAccompagnements::route('/'),
            'create' => CreateDemandeAccompagnement::route('/create'),
            'view' => ViewDemandeAccompagnement::route('/{record}'),
            'edit' => EditDemandeAccompagnement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $sae = Auth::user()->sae;
        return parent::getEloquentQuery()->whereBelongsTo($sae)->with(['entrepreneur.projet', 'programmeAccompagnement']);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
