<?php

namespace App\Filament\Partenaire\Resources\Saes\Pages;

use App\Filament\Partenaire\Resources\Saes\SaeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSae extends EditRecord
{
    protected static string $resource = SaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
