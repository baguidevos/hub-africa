<?php

namespace App\Filament\Sae\Resources\CoursResource\Pages;

use App\Filament\Sae\Resources\CoursResource\CoursResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCours extends EditRecord
{
    protected static string $resource = CoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
