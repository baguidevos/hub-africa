<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Pages;

use App\Filament\Admin\Resources\LivrableProjets\LivrableProjetResource;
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
