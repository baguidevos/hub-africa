<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Pages;

use App\Filament\Entrepreneur\Resources\Cours\CourResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCour extends ViewRecord
{
    protected static string $resource = CourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            EditAction::make(),
        ];
    }
}
