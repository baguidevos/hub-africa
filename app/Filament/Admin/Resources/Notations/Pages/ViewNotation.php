<?php

namespace App\Filament\Admin\Resources\Notations\Pages;

use App\Filament\Admin\Resources\Notations\NotationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNotation extends ViewRecord
{
    protected static string $resource = NotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
