<?php

namespace App\Filament\Admin\Resources\TypeDocumentSaes\Pages;

use App\Filament\Admin\Resources\TypeDocumentSaes\TypeDocumentSaeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTypeDocumentSae extends ViewRecord
{
    protected static string $resource = TypeDocumentSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
