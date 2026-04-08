<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTypeLivrableEntrepreneur extends CreateRecord
{
    protected static string $resource = TypeLivrableEntrepreneurResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sae_id'] = \Auth::user()->sae_id;

        dd($data);

        return $data;
    }
}
