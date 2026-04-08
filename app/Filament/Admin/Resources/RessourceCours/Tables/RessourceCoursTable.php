<?php

namespace App\Filament\Admin\Resources\RessourceCours\Tables;

use App\Filament\Admin\Resources\RessourceCours\RessourceCoursResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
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
                    ->url(RessourceCoursResource::getUrl('create', panel: filament()->getPanel('admin')->getId())),
            ])
            ->filters([
                SelectFilter::make('cour_id')
                    ->label('Cours')
                    ->relationship('cour', 'nom_du_cours'),
            ])
            ->recordActions([
                ViewAction::make(),
                //                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
