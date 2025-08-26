<?php

namespace App\Filament\Admin\Resources\Formulaires\Pages;

use App\Filament\Admin\Resources\Formulaires\FormulaireResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFormulaire extends ViewRecord
{
    protected static string $resource = FormulaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
