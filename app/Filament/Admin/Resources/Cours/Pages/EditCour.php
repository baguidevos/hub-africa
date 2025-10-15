<?php

namespace App\Filament\Admin\Resources\Cours\Pages;

use App\Filament\Admin\Resources\Cours\CourResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCour extends EditRecord
{
    protected static string $resource = CourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
