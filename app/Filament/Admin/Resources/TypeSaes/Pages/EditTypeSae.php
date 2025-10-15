<?php

namespace App\Filament\Admin\Resources\TypeSaes\Pages;

use App\Filament\Admin\Resources\TypeSaes\TypeSaeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTypeSae extends EditRecord
{
    protected static string $resource = TypeSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
