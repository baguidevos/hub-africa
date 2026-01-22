<?php

namespace App\Filament\Partenaire\Resources\seas\Pages;

use App\Filament\Partenaire\Resources\seas\seaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class Listseas extends ListRecords
{
    protected static string $resource = seaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
