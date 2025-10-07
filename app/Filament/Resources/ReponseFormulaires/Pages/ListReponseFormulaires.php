<?php

namespace App\Filament\Resources\ReponseFormulaires\Pages;

use App\Filament\Resources\ReponseFormulaires\ReponseFormulaireResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReponseFormulaires extends ListRecords
{
    protected static string $resource = ReponseFormulaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
