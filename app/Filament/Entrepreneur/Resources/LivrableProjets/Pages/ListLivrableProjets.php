<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Pages;

use App\Filament\Entrepreneur\Resources\LivrableProjets\LivrableProjetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLivrableProjets extends ListRecords
{
    protected static string $resource = LivrableProjetResource::class;

    protected ?string $heading = 'Livrables du projet';

    protected static ?string $breadcrumb = 'Liste des fichiers du projet';

    protected function getHeaderActions(): array
    {
        return [
            //            CreateAction::make(),
            LivrableProjetResource::joinFileAction(),
        ];
    }
}
