<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Pages;

use App\Filament\Entrepreneur\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDemandeAccompagnements extends ListRecords
{
    protected static string $resource = DemandeAccompagnementResource::class;

    protected ?string $heading = 'Demandes aux Saes';

    protected static ?string $breadcrumb = 'Liste des demandes';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Faire une demande'),
        ];
    }
}
