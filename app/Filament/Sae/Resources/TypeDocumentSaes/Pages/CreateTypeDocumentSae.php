<?php

namespace App\Filament\Sae\Resources\TypeDocumentSaes\Pages;

use App\Filament\Sae\Resources\TypeDocumentSaes\TypeDocumentSaeResource;
use App\Services\AuthServices;
use Filament\Resources\Pages\CreateRecord;

class CreateTypeDocumentSae extends CreateRecord
{
    protected static string $resource = TypeDocumentSaeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sae_id'] = AuthServices::AuthUserSae()->id;

        return $data;
    }
}
