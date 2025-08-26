<?php

namespace App\Filament\Admin\Resources\ReponseFormulaires\Pages;

use App\Filament\Admin\Resources\ReponseFormulaires\ReponseFormulaireResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewReponseFormulaire extends ViewRecord
{
    protected static string $resource = ReponseFormulaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
