<?php

namespace App\Filament\Resources\ProgrammeAccompagnementResource\Pages;

use App\Filament\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgrammeAccompagnement extends CreateRecord
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
