<?php

namespace App\Filament\Coachs\Resources\Projets\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use Filament\Actions\CreateAction;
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
