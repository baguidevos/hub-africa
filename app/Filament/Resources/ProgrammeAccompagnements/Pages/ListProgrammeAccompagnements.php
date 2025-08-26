<?php

namespace App\Filament\Resources\ProgrammeAccompagnementResource\Pages;

use App\Filament\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgrammeAccompagnements extends ListRecords
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
