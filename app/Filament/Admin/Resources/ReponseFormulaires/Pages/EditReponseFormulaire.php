<?php

namespace App\Filament\Admin\Resources\ReponseFormulaires\Pages;

use App\Filament\Admin\Resources\ReponseFormulaires\ReponseFormulaireResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReponseFormulaire extends EditRecord
{
    protected static string $resource = ReponseFormulaireResource::class;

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
