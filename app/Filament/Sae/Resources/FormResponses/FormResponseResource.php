<?php

namespace App\Filament\Sae\Resources\FormResponses;

use App\Filament\Sae\Resources\FormResponses\Pages\CreateFormResponse;
use App\Filament\Sae\Resources\FormResponses\Pages\EditFormResponse;
use App\Filament\Sae\Resources\FormResponses\Pages\ListFormResponses;
use App\Filament\Sae\Resources\FormResponses\Pages\ViewFormResponse;
use App\Filament\Sae\Resources\FormResponses\Schemas\FormResponseForm;
use App\Filament\Sae\Resources\FormResponses\Schemas\FormResponseInfolist;
use App\Filament\Sae\Resources\FormResponses\Tables\FormResponsesTable;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Models\FormResponse;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class FormResponseResource extends Resource
{
    use AccessResourceTrait;

    protected static ?string $model = FormResponse::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentChartBar;

    protected static ?string $navigationLabel = 'Reponses aux formulaires';

    protected static ?int $navigationSort = 5;

    protected static string|UnitEnum|null $navigationGroup = 'Appels a candidature';

    public static function form(Schema $schema): Schema
    {
        return FormResponseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FormResponseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FormResponsesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('form', function (Builder $query) {
                $query->where('sae_id', auth()->user()->sae_id);
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFormResponses::route('/'),
            'create' => CreateFormResponse::route('/create'),
            'view' => ViewFormResponse::route('/{record}'),
            'edit' => EditFormResponse::route('/{record}/edit'),
        ];
    }
}
