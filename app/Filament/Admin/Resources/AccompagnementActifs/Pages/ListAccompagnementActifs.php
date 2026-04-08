<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Pages;

use App\Filament\Admin\Resources\AccompagnementActifs\AccompagnementActifResource;
use Filament\Actions\CreateAction;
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
