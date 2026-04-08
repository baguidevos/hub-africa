<?php

namespace App\Filament\Sae\Clusters\Evenement\Resources\Evenements\Pages;

use App\Filament\Sae\Clusters\Evenement\Resources\Evenements\EvenementResource;
use App\Filament\Sae\Clusters\Evenement\Resources\Evenements\Schemas\EvenementForm;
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
                    $sae_id = auth()->user()->sae_id;
                    $data['sae_id'] = $sae_id;

                    // Extraire les activités avant la création
                    $activites = $data['activites'] ?? [];
                    unset($data['activites']);

                    // Créer l'événement
                    $evenement = Evenement::create($data);

                    // Associer les activités
                    foreach ($activites as $activite) {
                        $activite['sae_id'] = $sae_id;
                        $evenement->activites()->create($activite);
                    }
                }),
        ];
    }
}
