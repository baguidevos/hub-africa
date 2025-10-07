<?php

namespace App\Filament\Admin\Resources\TypeDocumentSaes\Pages;

use App\Filament\Admin\Resources\TypeDocumentSaes\TypeDocumentSaeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTypeDocumentSaes extends ListRecords
{
    protected static string $resource = TypeDocumentSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
