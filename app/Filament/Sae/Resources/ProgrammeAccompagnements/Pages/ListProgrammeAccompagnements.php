<?php

namespace App\Filament\Sae\Resources\ProgrammeAccompagnements\Pages;

use App\Filament\Sae\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgrammeAccompagnements extends ListRecords
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected ?string $heading = 'Listes de vos programmes d\'accompagnements';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Lancer un programme')
                ->slideOver()
                ->icon('heroicon-o-plus')
                ->color('primary'),
        ];
    }
}
