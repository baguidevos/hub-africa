<?php

namespace App\Filament\Admin\Resources\Notations\Pages;

use App\Filament\Admin\Resources\Notations\NotationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditNotation extends EditRecord
{
    protected static string $resource = NotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
