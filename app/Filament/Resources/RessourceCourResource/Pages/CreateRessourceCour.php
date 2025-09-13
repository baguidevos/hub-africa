<?php

namespace App\Filament\Resources\RessourceCourResource\Pages;

use App\Filament\Resources\RessourceCourResource\RessourceCourResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRessourceCour extends CreateRecord
{
    protected static string $resource = RessourceCourResource::class;

    protected ?string $heading = "Ajouter des ressources";


    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
