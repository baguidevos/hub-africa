<?php

namespace App\Filament\Resources\Universites\Pages;

use App\Filament\Resources\Universites\UniversiteResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUniversite extends ViewRecord
{
    protected static string $resource = UniversiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
