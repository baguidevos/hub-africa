<?php

namespace App\Filament\Sae\Resources\AccompagnementActifs\Pages;

use App\Filament\Sae\Resources\AccompagnementActifs\AccompagnementActifResource;
use Filament\Resources\Pages\ViewRecord;

class ViewAccompagnementActif extends ViewRecord
{
    protected static string $resource = AccompagnementActifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            EditAction::make(),
        ];
    }
}
