<?php

namespace App\Filament\Sae\Resources\RessourceCourResource\Pages;

use App\Filament\Sae\Resources\RessourceCourResource\RessourceCourResource;
use Filament\Resources\Pages\ListRecords;

class ListRessourceCours extends ListRecords
{
    protected static string $resource = RessourceCourResource::class;

    protected ?string $heading = 'Liste des ressources';

    protected function getHeaderActions(): array
    {
        return [
            //            CreateAction::make()
            //            ->label('Ajouter une ressource'),
        ];
    }
}
