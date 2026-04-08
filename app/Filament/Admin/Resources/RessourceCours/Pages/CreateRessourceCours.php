<?php

namespace App\Filament\Admin\Resources\RessourceCours\Pages;

use App\Filament\Admin\Resources\RessourceCours\RessourceCoursResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRessourceCours extends CreateRecord
{
    protected static string $resource = RessourceCoursResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        dd($data);

        return parent::mutateFormDataBeforeCreate($data);
    }
}
