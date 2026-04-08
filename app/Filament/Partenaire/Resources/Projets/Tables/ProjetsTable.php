<?php

namespace App\Filament\Partenaire\Resources\Projets\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Partenaire\Resources\Projets\ProjetResource;
use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                View::make('filament.partenaire.resources.projets.projet_card'),
                //                ProjetsRelationManager::getTextColumnTableComponent('blocages'),

            ])->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3])->extraAttributes(['class' => 'p-0'])
            ->filters([
                SelectFilter::make('saes')
                    ->relationship('saes', 'nom_sae')
                    ->preload()
                    ->searchable()
                    ->label('SAE'),
                // TrashedFilter::make(),
            ])
            ->emptyStateHeading('Aucun projet accepté')
            ->emptyStateDescription('Veuillez accepter un projet !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn () => DemandeAccompagnementResource::getUrl()),
            ])
            ->emptyStateDescription('Veuillez accepter un projet pour le voir apparaître ici !')
            ->recordActionsAlignment('start')
            ->recordActions([
                ViewAction::make('detail')
                    ->label('Voir le projet')
                    ->button()
                    ->icon(Heroicon::Eye)
                    ->color(Color::Purple),
                Action::make('document')
                    ->label('Voir les documents')
                    ->url(fn ($record) => ProjetResource::getUrl('livrables', ['record' => $record]))
                    ->button()
                    ->icon(Heroicon::DocumentCheck)
                    ->color(Color::Blue),

            ])
            ->headerActions([
                FilamentExportHeaderAction::make('exporter')
                    ->outlined()
                    ->disabled()
                    ->label('Exporter les projets')
                    ->icon(Heroicon::ArrowDownTray)
                    ->color('success')
                    ->size('lg'),
            ]);
    }
}
