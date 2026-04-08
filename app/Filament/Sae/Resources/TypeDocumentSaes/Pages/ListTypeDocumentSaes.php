<?php

namespace App\Filament\Sae\Resources\TypeDocumentSaes\Pages;

use App\Filament\Sae\Resources\TypeDocumentSaes\TypeDocumentSaeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTypeDocumentSaes extends ListRecords
{
    protected static string $resource = TypeDocumentSaeResource::class;

    protected ?string $heading = 'Vos types de documents';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
