<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Pages;

use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\EvenementResource;
use App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Schemas\EvenementForm;
use App\Models\Evenement;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListEvenements extends ListRecords
{
    protected static string $resource = EvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter un évènement')
                ->schema(fn (Schema $schema) => EvenementForm::configure($schema))
                ->action(function (array $data) {
                    Evenement::create($data);
                }),
        ];
    }
}
