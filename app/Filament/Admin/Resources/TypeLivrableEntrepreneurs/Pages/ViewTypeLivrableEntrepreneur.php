<?php

namespace App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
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
