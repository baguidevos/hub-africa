<?php

namespace App\Filament\Resources\CoursResource\Pages;

use App\Filament\Resources\CoursResource\CoursResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;

class ViewCour extends ViewRecord
{
    protected static string $resource = CoursResource::class;
//    protected ?string $heading = "Liste des cours";


//    protected function getHeaderActions(): array
//    {
//        return [
//            CreateAction::make()
//            ->label('Ajouter un cours'),
//        ];
//    }
}
