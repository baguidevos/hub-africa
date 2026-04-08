<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Pages;

use App\Filament\Entrepreneur\Resources\Cours;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCour extends EditRecord
{
    protected static string $resource = Cours\CourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            DeleteAction::make(),
        ];
    }
}
