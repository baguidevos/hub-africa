<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTypeLivrableEntrepreneur extends EditRecord
{
    protected static string $resource = TypeLivrableEntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
