<?php

namespace App\Filament\Sae\Resources\FormResponses\Pages;

use App\Filament\Sae\Resources\FormResponses\FormResponseResource;
use Filament\Resources\Pages\ListRecords;

class ListFormResponses extends ListRecords
{
    protected static string $resource = FormResponseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
