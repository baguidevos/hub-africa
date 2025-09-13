<?php

namespace App\Filament\Resources\RessourceCourResource\Pages;

use App\Filament\Resources\RessourceCourResource\RessourceCourResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRessourceCour extends EditRecord
{
    protected static string $resource = RessourceCourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
