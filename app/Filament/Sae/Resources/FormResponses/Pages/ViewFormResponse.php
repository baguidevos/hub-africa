<?php

namespace App\Filament\Sae\Resources\FormResponses\Pages;

use App\Filament\Sae\Resources\FormResponses\FormResponseResource;
use Filament\Resources\Pages\ViewRecord;

class ViewFormResponse extends ViewRecord
{
    protected static string $resource = FormResponseResource::class;

    public function infolist(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return \App\Filament\Sae\Resources\FormResponses\Schemas\FormResponseInfolist::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
