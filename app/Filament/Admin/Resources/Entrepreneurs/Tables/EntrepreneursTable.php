<?php

namespace App\Filament\Admin\Resources\Entrepreneurs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class EntrepreneursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                ColumnGroup::make('S.A.E.', [
                    TextColumn::make('sae.nom_sae')
                        ->label('Nom S.A.E.')
                        ->searchable(isIndividual: true),
                    ImageColumn::make('sae.logo')
                        ->disk('public')
                        ->visibility('public')
                        ->label('Logo S.A.E.'),
                ])->wrapHeader(),
                ColumnGroup::make('Informations Personnelles', [
                    // TextColumn::make('sae.nom_sae')
                    //     ->numeric()
                    //     ->sortable(),
                    TextColumn::make('nom')
                        ->searchable(),
                    TextColumn::make('prenom')
                        ->searchable(),
                    TextColumn::make('genre')
                        ->searchable(),
                    TextColumn::make('telephone')
                        ->searchable(),
                    TextColumn::make('profession')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('nationalite')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('adresse')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('pays_residence')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('statut_professionnel')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('niveau_etude')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('domaine_etude')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                ]),

                ColumnGroup::make('Projet', [
                    TextColumn::make('projet.nom_du_projet')
                        ->placeholder('N/D')
                        ->label('Nom du projet'),
                    TextColumn::make('projet.niveau_accompagnement')
                        ->label('Niveau d\'accompagnement')
                        ->badge(),
                    ImageColumn::make('projet.logo')
                        ->label('Logo du projet')
                        ->visibility('public')
                        ->disk('public')
                        ->default(asset('images/errors/404.png')),
                ]),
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
            ->groups([
                'sae.nom_sae',
            ])
            ->defaultGroup('sae.nom_sae')
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()->button(),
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
