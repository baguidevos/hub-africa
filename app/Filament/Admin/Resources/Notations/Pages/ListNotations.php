<?php

namespace App\Filament\Admin\Resources\Notations\Pages;

use App\Filament\Admin\Resources\Notations\NotationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNotations extends ListRecords
{
    protected static string $resource = NotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
