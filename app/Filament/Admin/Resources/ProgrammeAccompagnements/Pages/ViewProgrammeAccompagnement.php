<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages;

use App\Filament\Admin\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProgrammeAccompagnement extends ViewRecord
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
