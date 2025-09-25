<?php

namespace App\Filament\Resources\ProgrammeAccompagnementResource\Pages;

use App\Filament\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use App\Helper\NotificationHelper;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class CreateProgrammeAccompagnement extends CreateRecord
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }

}
