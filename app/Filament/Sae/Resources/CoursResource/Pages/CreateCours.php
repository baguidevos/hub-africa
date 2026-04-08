<?php

namespace App\Filament\Sae\Resources\CoursResource\Pages;

use App\Filament\Sae\Resources\CoursResource\CoursResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCours extends CreateRecord
{
    protected static string $resource = CoursResource::class;

    protected ?string $heading = 'Ajouter un cour';

    protected function getHeaderActions(): array
    {
        return [

        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sae_id'] = \Auth::user()->sae_id;

        //        ds($data);

        return $data;
    }
}
