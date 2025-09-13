<?php

namespace App\Filament\Resources\RessourceCourResource\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
                    ->placeholder('N/D')

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
