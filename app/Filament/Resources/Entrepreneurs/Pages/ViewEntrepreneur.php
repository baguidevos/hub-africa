<?php

namespace App\Filament\Resources\Entrepreneurs\Pages;

use App\Filament\Resources\Entrepreneurs\EntrepreneurResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEntrepreneur extends ViewRecord
{
    protected static string $resource = EntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
