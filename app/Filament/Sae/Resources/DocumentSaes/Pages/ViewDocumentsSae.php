<?php

namespace App\Filament\Sae\Resources\DocumentSaes\Pages;

use App\Filament\Sae\Resources\DocumentSaes\DocumentsSaeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDocumentsSae extends ViewRecord
{
    protected static string $resource = DocumentsSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
