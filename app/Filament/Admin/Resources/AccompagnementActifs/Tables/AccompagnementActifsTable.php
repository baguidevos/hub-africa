<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Tables;

use App\Enums\StatutAccompagnementActifEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AccompagnementActifsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('entrepreneur.nom')
                    ->label('Entrepreneur')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('programmeAccompagnement.nom_du_programme')
                    ->label('Programme')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->searchable()
                    ->sortable(),

                SelectColumn::make('statut')
                    ->label('Statut')
                    ->options(StatutAccompagnementActifEnum::class)
                    ->selectablePlaceholder(false),

                TextColumn::make('date_debut')
                    ->label('Début')
                    ->date()
                    ->sortable(),

                TextColumn::make('date_fin_prevue')
                    ->label('Fin prévue')
                    ->date()
                    ->sortable(),

                TextColumn::make('date_fin_reelle')
                    ->label('Fin réelle')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutAccompagnementActifEnum::class),

                SelectFilter::make('sae_id')
                    ->label('SAE')
                    ->relationship('sae', 'nom_sae'),

                SelectFilter::make('programme_accompagnement_id')
                    ->label('Programme')
                    ->relationship('programmeAccompagnement', 'nom_du_programme'),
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
