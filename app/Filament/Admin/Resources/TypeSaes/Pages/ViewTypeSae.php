<?php

namespace App\Filament\Admin\Resources\TypeSaes\Pages;

use App\Filament\Admin\Resources\TypeSaes\TypeSaeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTypeSae extends ViewRecord
{
    protected static string $resource = TypeSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
