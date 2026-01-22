<?php

namespace App\Filament\Partenaire\Resources\Projets\Pages;

use App\Livewire\ListLivrables;
use App\Filament\Partenaire\Resources\Projets\ProjetResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\View\View;

class ViewProjet extends ViewRecord
{
    protected static string $resource = ProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
            Action::make('livrables')
                ->label('Voir les livrables')
                ->button()
                ->icon(Heroicon::DocumentText)
                ->color(Color::Emerald)
                ->url(fn($record) => ProjetResource::getUrl('livrables', ['record' => $record])),
        ];
    }
}
