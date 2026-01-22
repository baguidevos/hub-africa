<?php

namespace App\Filament\Partenaire\Resources\seas\Pages;

use App\Filament\Partenaire\Resources\seas\seaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class Editsea extends EditRecord
{
    protected static string $resource = seaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
