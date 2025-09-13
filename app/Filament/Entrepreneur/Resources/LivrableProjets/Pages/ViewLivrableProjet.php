<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Pages;

use App\Filament\Entrepreneur\Resources\LivrableProjets\LivrableProjetResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLivrableProjet extends ViewRecord
{
    protected static string $resource = LivrableProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
