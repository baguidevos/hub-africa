<?php

namespace App\Filament\Entrepreneur\Resources\BusinessPlans\Pages;

use App\Filament\Entrepreneur\Resources\BusinessPlans\BusinessPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessPlans extends ListRecords
{
    protected static string $resource = BusinessPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
