<?php

namespace App\Filament\Resources\Formulaires\Pages;

use App\Filament\Resources\Formulaires\FormulaireResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFormulaire extends CreateRecord
{
    protected static string $resource = FormulaireResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
//        dd($data);

//        $data['schema'] = json_encode($data['schema']);


        return $data;
    }
}
