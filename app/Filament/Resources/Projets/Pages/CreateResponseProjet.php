<?php

namespace App\Filament\Resources\ProjetResource\Pages;

use App\Filament\Resources\Projets\ProjetResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResponseProjet extends CreateRecord
{
    protected static string $resource = ProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
