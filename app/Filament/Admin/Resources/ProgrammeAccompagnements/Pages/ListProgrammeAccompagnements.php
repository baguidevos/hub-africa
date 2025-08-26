<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Pages;

use App\Filament\Admin\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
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
