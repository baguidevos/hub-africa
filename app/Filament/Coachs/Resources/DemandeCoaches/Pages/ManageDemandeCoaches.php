<?php

namespace App\Filament\Coachs\Resources\DemandeCoaches\Pages;

use App\Enums\TypeUserEnum;
use App\Filament\Coachs\Resources\DemandeCoaches\DemandeCoachResource;
use App\Mail\DemandeCoachMailable;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ManageDemandeCoaches extends ManageRecords
{
    protected static string $resource = DemandeCoachResource::class;

    public function hasResourceBreadcrumbs(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['coach_id'] = Auth::id();

                    return $data;
                })
                ->after(function ($record) {
                    $responsables = User::where('sae_id', $record->sae_id)
                        ->whereHas('typeUser', fn ($query) => $query->where('libelle', TypeUserEnum::Responsable->value))
                        ->get();

                    foreach ($responsables as $responsable) {
                        Mail::to($responsable->email)->send(new DemandeCoachMailable($record, 'created'));
                    }
                }),
        ];
    }
}
