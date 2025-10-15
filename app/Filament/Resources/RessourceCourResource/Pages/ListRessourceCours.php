<?php

namespace App\Filament\Resources\RessourceCourResource\Pages;

use App\Filament\Resources\RessourceCourResource\RessourceCourResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRessourceCours extends ListRecords
{
    protected static string $resource = RessourceCourResource::class;

    protected ?string $heading = "Liste des ressources";

    protected function getHeaderActions(): array
    {
        return [
//            CreateAction::make()
//            ->label('Ajouter une ressource'),
        ];
    }
}
