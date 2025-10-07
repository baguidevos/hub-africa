<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Pages;

use App\Filament\Entrepreneur\Resources\Cours;
use App\Models\Cour;
use Filament\Resources\Pages\CreateRecord;

class CreateCour extends CreateRecord
{
    protected static string $resource = Cours\CourResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
