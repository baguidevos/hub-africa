<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Pages;

use App\Filament\Admin\Resources\DocumentsSaes\DocumentsSaeResource;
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
