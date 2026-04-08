<?php

namespace App\Filament\Sae\Resources\AccompagnementActifs\Pages;

use App\Filament\Sae\Resources\AccompagnementActifs\AccompagnementActifResource;
use Filament\Resources\Pages\ListRecords;

class ListAccompagnementActifs extends ListRecords
{
    protected static string $resource = AccompagnementActifResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            CreateAction::make(),
        ];
    }
}
