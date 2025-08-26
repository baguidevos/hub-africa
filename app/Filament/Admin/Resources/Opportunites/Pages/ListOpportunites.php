<?php

namespace App\Filament\Admin\Resources\Opportunites\Pages;

use App\Filament\Admin\Resources\Opportunites\OpportuniteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOpportunites extends ListRecords
{
    protected static string $resource = OpportuniteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
