<?php

namespace App\Filament\Entrepreneur\Resources\Cours;

use App\Filament\Entrepreneur\Resources\Cours\Pages\CreateCour;
use App\Filament\Entrepreneur\Resources\Cours\Pages\EditCour;
use App\Filament\Entrepreneur\Resources\Cours\Pages\ListCours;
use App\Filament\Entrepreneur\Resources\Cours\Pages\ViewCour;
use App\Filament\Entrepreneur\Resources\Cours\Schemas\CourForm;
use App\Filament\Entrepreneur\Resources\Cours\Schemas\CourInfolist;
use App\Filament\Entrepreneur\Resources\Cours\Tables\CoursTable;
use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\Entrepreneur;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class CourResource extends Resource
{

    use AccessEntrepreneurResourceTrait;

    protected static ?string $model = \App\Models\Cour::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static ?string $recordTitleAttribute = 'nom_du_cours';

    protected static string|UnitEnum|null $navigationGroup = 'Formation';

    // public static function canAccess(): bool
    // {
    //     return ! Auth::guard('entrepreneur')->guest();
    // }

    public static function form(Schema $schema): Schema
    {
        return CourForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoursTable::configure($table);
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
            'index' => ListCours::route('/'),
            'create' => CreateCour::route('/create'),
            'view' => ViewCour::route('/{record}'),
            'edit' => EditCour::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        /**
         * @var Entrepreneur $entrepreneur
         */
        $entrepreneur = Auth::guard('entrepreneur')->user()?->load('projet');

        return parent::getEloquentQuery()->whereBelongsTo($entrepreneur?->sae, 'sae')
            ->whereEtapeAccompagnement($entrepreneur->projet->etape_actuelle);
    }
}
