<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTypeLivrableEntrepreneur extends ViewRecord
{
    protected static string $resource = TypeLivrableEntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
