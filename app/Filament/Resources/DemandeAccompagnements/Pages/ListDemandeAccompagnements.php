<?php

namespace App\Filament\Resources\DemandeAccompagnements\Pages;

use App\Filament\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDemandeAccompagnements extends ListRecords
{
    protected static string $resource = DemandeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //CreateAction::make(),
        ];
    }
}
