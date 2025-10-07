<?php

namespace App\Filament\Admin\Resources\BusinessPlans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BusinessPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('num_enregistrement')
                    ->searchable(),
                TextColumn::make('date_debut_activite')
                    ->date()
                    ->sortable(),
                TextColumn::make('annee_demarrage')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ca_mensuel')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ca_annuel')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ca_annee_passee')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ca_annuel_passe')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('depenses_mensuelles')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('benefices_net_moyen')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
