<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Pages;

use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\EvenementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEvenement extends ViewRecord
{
    protected static string $resource = EvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
