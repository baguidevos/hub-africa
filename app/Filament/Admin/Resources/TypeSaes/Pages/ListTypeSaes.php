<?php

namespace App\Filament\Admin\Resources\TypeSaes\Pages;

use App\Filament\Admin\Resources\TypeSaes\TypeSaeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTypeSaes extends ListRecords
{
    protected static string $resource = TypeSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
