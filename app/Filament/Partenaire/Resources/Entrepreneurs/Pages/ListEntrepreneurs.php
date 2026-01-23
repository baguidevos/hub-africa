<?php

namespace App\Filament\Partenaire\Resources\Entrepreneurs\Pages;

use App\Filament\Partenaire\Resources\Entrepreneurs\EntrepreneurResource;
use Filament\Resources\Pages\ListRecords;

class ListEntrepreneurs extends ListRecords
{
    protected static string $resource = EntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
