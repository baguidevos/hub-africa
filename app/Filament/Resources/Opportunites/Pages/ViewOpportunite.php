<?php

namespace App\Filament\Resources\Opportunites\Pages;

use App\Filament\Resources\Opportunites\OpportuniteResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOpportunite extends ViewRecord
{
    protected static string $resource = OpportuniteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
