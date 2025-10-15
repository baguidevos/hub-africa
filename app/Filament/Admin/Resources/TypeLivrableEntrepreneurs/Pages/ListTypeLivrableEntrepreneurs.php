<?php

namespace App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTypeLivrableEntrepreneurs extends ListRecords
{
    protected static string $resource = TypeLivrableEntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
