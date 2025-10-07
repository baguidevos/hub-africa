<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Pages;

use App\Filament\Admin\Resources\DocumentsSaes\DocumentsSaeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentsSaes extends ListRecords
{
    protected static string $resource = DocumentsSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
