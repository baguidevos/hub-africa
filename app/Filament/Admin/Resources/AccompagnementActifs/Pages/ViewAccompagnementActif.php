<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Pages;

use App\Filament\Admin\Resources\AccompagnementActifs\AccompagnementActifResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAccompagnementActif extends ViewRecord
{
    protected static string $resource = AccompagnementActifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
