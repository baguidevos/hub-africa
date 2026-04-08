<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Pages;

use App\Filament\Entrepreneur\Resources\Cours\CourResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCours extends ListRecords
{
    protected static string $resource = CourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //            CreateAction::make(),
        ];
    }
}
