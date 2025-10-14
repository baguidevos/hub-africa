<?php

namespace App\Filament\Clusters\Evenement\Resources\Activites\Pages;

use App\Actions\ActiviteActions\CreateActiviteAction;
use App\Filament\Clusters\Evenement\Resources\Activites\ActiviteResource;
use App\Filament\Clusters\Evenement\Resources\Activites\Schemas\ActiviteForm;
use App\Models\Activite;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListActivites extends ListRecords
{
    protected static string $resource = ActiviteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter une activité')
                ->schema(fn(Schema $schema) => ActiviteForm::configure($schema))
                ->action(function (array $data) {
                    CreateActiviteAction::create($data);
                }),
        ];
    }
}
