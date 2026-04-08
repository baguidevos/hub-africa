<?php

namespace App\Filament\Admin\Resources\RessourceCours\Pages;

use App\Filament\Admin\Resources\RessourceCours\RessourceCoursResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRessourceCours extends ListRecords
{
    protected static string $resource = RessourceCoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            CreateAction::make(),
        ];
    }
}
