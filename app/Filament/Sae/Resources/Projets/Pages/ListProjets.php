<?php

namespace App\Filament\Sae\Resources\Projets\Pages;

use App\Filament\Sae\Resources\Projets\ProjetResource;
use Filament\Resources\Pages\ListRecords;

class ListProjets extends ListRecords
{
    protected static string $resource = ProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
