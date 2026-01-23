<?php

namespace App\Filament\Partenaire\Resources\Saes\Pages;

use App\Filament\Partenaire\Resources\Saes\SaeResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewSae extends ViewRecord
{
    protected static string $resource = SaeResource::class;

    protected string $view = 'filament.partenaire.resources.saes.pages.view-page';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('documents')
                ->label('Voir les documents')
                ->button()
                ->icon(Heroicon::OutlinedDocumentText)
                ->color(Color::Emerald)
                ->url(fn($record) => SaeResource::getUrl('documents', ['record' => $record])),
        ];
    }

    protected function getViewData(): array
    {
        // dd($this->record->loadCount(['coachs', 'entrepreneurs2','programmeAccompagnements','projets'])->load(['projets.entrepreneur']));
        return array_merge(parent::getViewData(), [
            'record' => $this->record->loadCount(['coachs', 'entrepreneurs2', 'programmeAccompagnements', 'projets'])->load(['projets']),
        ]);
    }
}
