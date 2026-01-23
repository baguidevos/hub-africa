<?php

namespace App\Filament\Sae\Resources\DemandeAccompagnements\Pages;

use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDemandeAccompagnement extends ViewRecord
{
    protected static string $resource = DemandeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
