<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Participants\Pages;

use App\Filament\Admin\Clusters\Evenement\Resources\Participants\ParticipantResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewParticipant extends ViewRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
