<?php

namespace App\Filament\Partenaire\Resources\Saes\Pages;

use App\Filament\Partenaire\Resources\Saes\SaeResource;
use App\Filament\Partenaire\Resources\Saes\Tables\SaeDocumentsTable;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;

class SaeDocuments extends ManageRelatedRecords
{
    protected static string $resource = SaeResource::class;

    protected static string $relationship = 'documents';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getNavigationLabel(): string
    {
        return 'Documents';
    }

    public function table(Table $table): Table
    {
        return SaeDocumentsTable::configure($table);
    }

    protected function modifyQuery(Builder $query): Builder
    {
        return $query->where('est_public', true);
    }
}
