<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages;

use App\Filament\Admin\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProgrammeAccompagnement extends EditRecord
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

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
