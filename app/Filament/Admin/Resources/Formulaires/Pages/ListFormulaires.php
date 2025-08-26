<?php

namespace App\Filament\Admin\Resources\Formulaires\Pages;

use App\Filament\Admin\Resources\Formulaires\FormulaireResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFormulaires extends ListRecords
{
    protected static string $resource = FormulaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
