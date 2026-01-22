<?php

namespace App\Filament\Partenaire\Resources\Projets\Pages;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use App\Filament\Partenaire\Resources\Projets\ProjetResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use BackedEnum;


class ProjetLivrables extends ManageRelatedRecords
{
    protected static string $resource = ProjetResource::class;

    protected static string $relationship = 'livrables';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    public static function getNavigationLabel(): string
    {
        return 'Livrables';
    }

    public function table(Table $table): Table
    {
        return LivrableProjetsTable::configure($table);
    }
}
