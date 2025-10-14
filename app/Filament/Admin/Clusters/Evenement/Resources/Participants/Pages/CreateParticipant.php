<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Participants\Pages;

use App\Filament\Admin\Clusters\Evenement\Resources\Participants\ParticipantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateParticipant extends CreateRecord
{
    protected static string $resource = ParticipantResource::class;
}
