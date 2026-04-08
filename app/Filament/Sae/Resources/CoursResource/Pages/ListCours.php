<?php

namespace App\Filament\Sae\Resources\CoursResource\Pages;

use App\Filament\Sae\Resources\CoursResource\CoursResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCours extends ListRecords
{
    protected static string $resource = CoursResource::class;

    protected ?string $heading = 'Liste des cours';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter un cours'),
        ];
    }
}
