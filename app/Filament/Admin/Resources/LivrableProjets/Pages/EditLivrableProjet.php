<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Pages;

use App\Filament\Admin\Resources\LivrableProjets\LivrableProjetResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLivrableProjet extends EditRecord
{
    protected static string $resource = LivrableProjetResource::class;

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
