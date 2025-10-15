<?php

namespace App\Filament\Admin\Resources\RessourceCours\Pages;

use App\Filament\Admin\Resources\RessourceCours\RessourceCoursResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRessourceCours extends ViewRecord
{
    protected static string $resource = RessourceCoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
