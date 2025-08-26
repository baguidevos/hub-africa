<?php

namespace App\Filament\Resources\Formulaires\Pages;

use App\Filament\Resources\Formulaires\FormulaireResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFormulaire2 extends ViewRecord
{
    protected static string $resource = FormulaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
