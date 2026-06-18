<?php

namespace App\Filament\Sae\Resources\Entrepreneurs\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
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
                        ->searchable(isIndividual: true)
                        ->placeholder('En attente d\'adhésion')
                        ->color(fn ($record) => $record->sae_id ? 'primary' : 'warning')
                        ->badge(fn ($record) => ! $record->sae_id),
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
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('approuver')
                        ->label('Approuver l\'adhésion')
                        ->icon(Heroicon::CheckBadge)
                        ->color('success')
                        ->hidden(fn ($record) => $record->sae_id !== null)
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update([
                                'sae_id' => $record->requested_sae_id,
                                'requested_sae_id' => null,
                                'statut_approbation' => true,
                            ]);

                            Notification::make()
                                ->title('Entrepreneur approuvé avec succès !')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approuver_adhesions')
                        ->label('Approuver les adhésions')
                        ->icon(Heroicon::CheckBadge)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $approvedCount = 0;

                            $records->each(function ($record) use (&$approvedCount) {
                                if ($record->sae_id === null && $record->requested_sae_id !== null) {
                                    $record->update([
                                        'sae_id' => $record->requested_sae_id,
                                        'requested_sae_id' => null,
                                        'statut_approbation' => true,
                                    ]);
                                    $approvedCount++;
                                }
                            });

                            if ($approvedCount > 0) {
                                Notification::make()
                                    ->title("{$approvedCount} adhésion(s) approuvée(s) avec succès !")
                                    ->success()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title("Aucune adhésion n'a été approuvée.")
                                    ->warning()
                                    ->send();
                            }
                        }),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
