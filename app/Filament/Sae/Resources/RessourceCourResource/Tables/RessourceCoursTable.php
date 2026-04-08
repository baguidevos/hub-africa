<?php

namespace App\Filament\Sae\Resources\RessourceCourResource\Tables;

use App\Filament\Sae\Resources\RessourceCourResource\RessourceCourResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RessourceCoursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cour.nom_du_cours')
                    ->label('Cours'),
                TextColumn::make('chemin_de_la_ressource')
                    ->label('Chemin de la ressource'),

                TextColumn::make('lien_drive_de_la_ressource')
                    ->placeholder('N/D')
                    ->label('Line drive'),

                TextColumn::make('type_de_la_ressource')
                    ->label('Type de ressource')
                    ->placeholder('N/D'),

            ])
            ->emptyStateHeading('Aucune resource disponible à ce jour')
            ->emptyStateDescription('Veuillez créer une ressource pour commencer !')
            ->emptyStateActions([
                Action::make('creer_cours')
                    ->label('Créer une ressource')
                    ->url(RessourceCourResource::getUrl('create', panel: filament()->getPanel('saes')->getId())),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                //                EditAction::make(),
                DeleteAction::make(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
