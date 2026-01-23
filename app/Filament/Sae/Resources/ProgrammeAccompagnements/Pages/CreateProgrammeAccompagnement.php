<?php
namespace App\Filament\Sae\Resources\ProgrammeAccompagnements\Pages;


use App\Filament\Sae\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgrammeAccompagnement extends CreateRecord
{
    protected static string $resource = ProgrammeAccompagnementResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {


        // dd($data);

        return $data;
    }

}
