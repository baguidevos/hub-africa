<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Pages;

use App\Filament\Admin\Resources\AccompagnementActifs\AccompagnementActifResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAccompagnementActif extends EditRecord
{
    protected static string $resource = AccompagnementActifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
