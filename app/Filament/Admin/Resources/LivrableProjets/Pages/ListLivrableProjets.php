<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Pages;

use App\Filament\Admin\Resources\LivrableProjets\LivrableProjetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLivrableProjets extends ListRecords
{
    protected static string $resource = LivrableProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
