<?php

namespace App\Filament\Admin\Resources\BusinessPlans\Pages;

use App\Filament\Admin\Resources\BusinessPlans\BusinessPlanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessPlan extends CreateRecord
{
    protected static string $resource = BusinessPlanResource::class;
}
