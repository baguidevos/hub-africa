<?php

namespace App\Filament\Resources\TypeLivrableEntrepreneurs\Pages;

use App\Filament\Resources\TypeLivrableEntrepreneurs\TypeLivrableEntrepreneurResource;
use App\Models\TypeLivrableEntrepreneur;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListTypeLivrableEntrepreneurs extends ListRecords
{
    protected static string $resource = TypeLivrableEntrepreneurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Ajouter un type de livrable')
            ->mutateDataUsing(function($data){
                $data['sae_id'] = Auth::user()->sae_id;
//                $tlentrepreneur = TypeLivrableEntrepreneur::create($data);
                return $data;
            } ),
        ];
    }
}
