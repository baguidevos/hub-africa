<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProgrammeAccompagnementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('nom_du_programme')
                    ->label('Nom du programme')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('form.title')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('projets_count')
                ->counts('projets')
                ->badge()
                ->label('Nombre de projets'),
                TextColumn::make('date_debut')
                    ->label('Date début')
                    ->date()
                    ->sortable(),

                TextColumn::make('date_fin')
                    ->label('Date fin')
                    ->date()
                    ->sortable(),
                TextColumn::make('debut_inscription')
                    ->date()
                    ->sortable(),
                TextColumn::make('fin_inscription')
                    ->date()
                    ->sortable(),

                IconColumn::make('etat_de_fermeture')
                    ->label('Fermé')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('sae_id')
                    ->label('SAE')
                    ->relationship('sae', 'nom_sae'),

                TernaryFilter::make('etat_de_fermeture')
                    ->label('État de fermeture'),
            ])
            ->recordActions([
                ViewAction::make(),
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
