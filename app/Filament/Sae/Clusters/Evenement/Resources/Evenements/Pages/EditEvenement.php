<?php

namespace App\Filament\Sae\Clusters\Evenement\Resources\Evenements\Pages;

use App\Filament\Sae\Clusters\Evenement\Resources\Evenements\EvenementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEvenement extends EditRecord
{
    protected static string $resource = EvenementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $sae_id = auth()->user()->sae_id;

        // Extraire les activités avant la création
        $activites = $data['activites'] ?? [];
        unset($data['activites']);


        // Associer les activités
        foreach ($activites as $activite) {
            $activite['sae_id'] = $sae_id;
            $this->record->activites()->updateOrCreate($activite);
        }

        return $data;
    }
}
