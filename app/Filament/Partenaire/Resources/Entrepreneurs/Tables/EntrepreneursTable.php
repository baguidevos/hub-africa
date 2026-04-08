<?php

namespace App\Filament\Partenaire\Resources\Entrepreneurs\Tables;

use Filament\Actions\Action;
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
                    ImageColumn::make('sae.logoUrl')
                        ->label('Logo S.A.E.'),
                ])->wrapHeader(),
                ColumnGroup::make('Informations Personnelles', [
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
                    ImageColumn::make('projet.logoUrl')
                        ->label('Logo du projet')
                        ->default(asset('images/errors/404.png')),
                ]),
                TextColumn::make('created_at')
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
                Action::make('voir_projet')
                    ->label('Voir le projet')
                    ->icon('heroicon-o-briefcase')
                    ->color('info')
                    ->url(fn ($record) => $record->projet ? \App\Filament\Partenaire\Resources\Projets\ProjetResource::getUrl('view', ['record' => $record->projet->id]) : null)
                    ->hidden(fn ($record) => ! $record->projet),
            ]);
    }
}
