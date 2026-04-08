<?php

namespace App\Filament\Sae\Resources\DemandeAccompagnements\Pages;

use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Resources\Pages\ListRecords;

class ListDemandeAccompagnements extends ListRecords
{
    protected static string $resource = DemandeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
