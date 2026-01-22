<?php

namespace App\Filament\Partenaire\Resources\seas\Pages;

use App\Filament\Partenaire\Resources\seas\seaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class Viewsea extends ViewRecord
{
    protected static string $resource = seaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
