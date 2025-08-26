<?php

namespace App\Filament\Entrepreneur\Resources\BusinessPlans\Pages;

use App\Filament\Entrepreneur\Resources\BusinessPlans\BusinessPlanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBusinessPlan extends ViewRecord
{
    protected static string $resource = BusinessPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
