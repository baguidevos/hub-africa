<?php

namespace App\Filament\Admin\Resources\DemandeAccompagnements\Tables;

use App\Enums\StatutDemandeEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DemandeAccompagnementsTable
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
                    ->sortable(),

                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->searchable()
                    ->sortable(),

                SelectColumn::make('statut_demande')
                    ->label('Statut')
                    ->options(StatutDemandeEnum::class)
                    ->selectablePlaceholder(false),

                TextColumn::make('date_demande')
                    ->label('Date demande')
                    ->date()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('statut_demande')
                    ->label('Statut')
                    ->options(StatutDemandeEnum::class),

                SelectFilter::make('sae_id')
                    ->label('SAE')
                    ->relationship('sae', 'nom_sae'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
