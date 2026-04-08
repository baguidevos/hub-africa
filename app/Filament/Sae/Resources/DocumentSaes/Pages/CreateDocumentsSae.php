<?php

namespace App\Filament\Sae\Resources\DocumentSaes\Pages;

use App\Filament\Sae\Resources\DocumentSaes\DocumentsSaeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateDocumentsSae extends CreateRecord
{
    protected static string $resource = DocumentsSaeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sae_id'] = Auth::user()->sae_id;
        $data['user_id'] = Auth::user()->id;

        return $data;
    }
}
