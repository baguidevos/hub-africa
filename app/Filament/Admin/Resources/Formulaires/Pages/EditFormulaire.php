<?php

namespace App\Filament\Admin\Resources\Formulaires\Pages;

use App\Filament\Admin\Resources\Formulaires\FormulaireResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFormulaire extends EditRecord
{
    protected static string $resource = FormulaireResource::class;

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
