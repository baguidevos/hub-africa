<?php

namespace App\Filament\Admin\Resources\RessourceCours\Pages;

use App\Filament\Admin\Resources\RessourceCours\RessourceCoursResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRessourceCours extends EditRecord
{
    protected static string $resource = RessourceCoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
