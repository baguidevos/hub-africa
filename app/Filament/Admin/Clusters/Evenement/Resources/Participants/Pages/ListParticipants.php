<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Participants\Pages;

use App\Filament\Admin\Clusters\Evenement\Resources\Participants\ParticipantResource;
use App\Filament\Admin\Clusters\Evenement\Resources\Participants\Schemas\ParticipantForm;
use App\Models\Participant;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Schema;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter un participant')
                ->schema(fn (Schema $schema) => ParticipantForm::configure($schema))
                ->action(function (array $data) {
                    Participant::create($data);
                }),
        ];
    }
}
