<?php

namespace App\Filament\Sae\Resources\Users\Tables;

use App\Enums\GenreEnum;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->deferLoading()
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Non renseigné'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope')
                    ->copyable(),

                TextColumn::make('typeUser.libelle')
                    ->label('Type d\'utilisateur')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Admin' => 'danger',
                        'SAE Manager' => 'primary',
                        'Entrepreneur' => 'success',
                        'Mentor' => 'warning',
                        'Investisseur' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->badge()
                    ->color(fn ($record) => $record->sae_id ? 'info' : 'warning')
                    ->getStateUsing(fn ($record) => $record->sae_id ? $record->sae->nom_sae : ($record->requested_sae_id ? 'En attente d\'adhésion' : 'Aucun SAE'))
                    ->placeholder('Aucun SAE'),

                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                IconColumn::make('statut_approbation')
                    ->label('Approuvé')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning'),

                IconColumn::make('email_verified_at')
                    ->label('Email vérifié')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->email_verified_at !== null)
                    ->trueIcon('heroicon-o-shield-check')
                    ->falseIcon('heroicon-o-shield-exclamation')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->icon('heroicon-o-phone')
                    ->copyable()
                    ->placeholder('Non renseigné')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('profession')
                    ->label('Profession')
                    ->badge()
                    ->color('secondary')
                    ->placeholder('Non renseignée')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nationalite')
                    ->label('Nationalité')
                    ->icon('heroicon-o-flag')
                    ->placeholder('Non renseignée')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('genre')
                    ->label('Genre')
                    ->badge()
                    ->color('primary')
                    ->placeholder('Non renseigné')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('conditions_utilisation')
                    ->label('CGU acceptées')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-check')
                    ->falseIcon('heroicon-o-document-minus')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultGroup(
                Group::make('typeUser.libelle')
                    ->label('Type d\'utilisateur')
                    ->collapsible()
            )
            ->groups([
                Group::make('typeUser.libelle')
                    ->label('Type d\'utilisateur')
                    ->collapsible(),


                Group::make('is_active')
                    ->label('Statut d\'activité')
                    ->collapsible()
                    ->getTitleFromRecordUsing(fn ($record) => $record->is_active ? 'Utilisateurs actifs' : 'Utilisateurs inactifs'
                    ),

                Group::make('statut_approbation')
                    ->label('Statut d\'approbation')
                    ->collapsible()
                    ->getTitleFromRecordUsing(fn ($record) => $record->statut_approbation ? 'Utilisateurs approuvés' : 'En attente d\'approbation'
                    ),

                Group::make('profession')
                    ->label('Profession')
                    ->collapsible(),

                Group::make('nationalite')
                    ->label('Nationalité')
                    ->collapsible(),
            ])
            ->filters([
                SelectFilter::make('type_user_id')
                    ->label('Type d\'utilisateur')
                    ->relationship('typeUser', 'libelle')
                    ->multiple()
                    ->preload(),

                SelectFilter::make('is_active')
                    ->label('Statut d\'activité')
                    ->options([
                        '1' => 'Actif',
                        '0' => 'Inactif',
                    ]),

                SelectFilter::make('statut_approbation')
                    ->label('Statut d\'approbation')
                    ->options([
                        '1' => 'Approuvé',
                        '0' => 'En attente',
                    ]),

                SelectFilter::make('conditions_utilisation')
                    ->label('CGU acceptées')
                    ->options([
                        '1' => 'Acceptées',
                        '0' => 'Non acceptées',
                    ]),

                SelectFilter::make('profession')
                    ->label('Profession')
                    ->options(fn () => User::query()
                        ->whereNotNull('profession')
                        ->distinct()
                        ->pluck('profession', 'profession')
                        ->toArray()
                    )
                    ->multiple()
                    ->searchable(),

                SelectFilter::make('genre')
                    ->label('Genre')
                    ->options(GenreEnum::class)
                    ->multiple(),
            ])
            ->recordActions([
                ActionGroup::make([
                //     ViewAction::make()
                //         ->color('info'),
                //     EditAction::make()
                //         ->color('warning'),

                    // Action pour désactiver/activer le compte
                    Action::make('toggle_active')
                        ->label(fn ($record) => $record->is_active ? 'Désactiver' : 'Activer')
                        ->icon(fn ($record) => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                        ->color(fn ($record) => $record->is_active ? 'danger' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(fn ($record) => $record->is_active ? 'Désactiver le compte' : 'Activer le compte')
                        ->modalDescription(fn ($record) => $record->is_active
                            ? 'Êtes-vous sûr de vouloir désactiver ce compte ? L\'utilisateur ne pourra plus se connecter.'
                            : 'Êtes-vous sûr de vouloir activer ce compte ? L\'utilisateur pourra se connecter.'
                        )
                        ->modalSubmitActionLabel(fn ($record) => $record->is_active ? 'Désactiver' : 'Activer')
                        ->action(function ($record) {
                            $previousState = $record->is_active;
                            $record->update(['is_active' => ! $record->is_active]);

                            Notification::make()
                                ->title($record->is_active ? 'Compte activé' : 'Compte désactivé')
                                ->body("Le compte de {$record->name} {$record->prenom} a été ".
                                       ($record->is_active ? 'activé' : 'désactivé').' avec succès.')
                                ->color($record->is_active ? 'success' : 'warning')
                                ->send();
                        }),
                        // ->visible(fn () => auth()->user()->can('manage_users')), // Optionnel: vérification de permission

                    // Action pour désapprouver/approuver le compte
                    Action::make('toggle_approval')
                        ->label(fn ($record) => $record->statut_approbation ? 'Désapprouver' : 'Approuver')
                        ->icon(fn ($record) => $record->statut_approbation ? 'heroicon-o-x-mark' : 'heroicon-o-check-badge')
                        ->color(fn ($record) => $record->statut_approbation ? 'warning' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(fn ($record) => $record->statut_approbation ? 'Désapprouver le compte' : 'Approuver le compte')
                        ->modalDescription(fn ($record) => $record->statut_approbation
                            ? 'Êtes-vous sûr de vouloir désapprouver ce compte ? L\'utilisateur pourrait perdre certains privilèges.'
                            : 'Êtes-vous sûr de vouloir approuver ce compte ? L\'utilisateur aura accès à toutes les fonctionnalités.'
                        )
                        ->modalSubmitActionLabel(fn ($record) => $record->statut_approbation ? 'Désapprouver' : 'Approuver')
                        ->action(function ($record) {
                            $isApproving = ! $record->statut_approbation;
                            
                            $data = ['statut_approbation' => $isApproving];
                            
                            if ($isApproving && $record->requested_sae_id) {
                                $data['sae_id'] = $record->requested_sae_id;
                                $data['requested_sae_id'] = null;
                            }
                            
                            $record->update($data);

                            Notification::make()
                                ->title($record->statut_approbation ? 'Compte approuvé' : 'Compte désapprouvé')
                                ->body("Le compte de {$record->name} {$record->prenom} a été ".
                                       ($record->statut_approbation ? 'approuvé' : 'désapprouvé').' avec succès.')
                                ->color($record->statut_approbation ? 'success' : 'warning')
                                ->send();
                        }),
                        // ->visible(fn () => auth()->user()->can('approve_users')), // Optionnel: vérification de permission

                    // Action combinée pour désactiver ET désapprouver
                    Action::make('suspend_account')
                        ->label('Suspendre le compte')
                        ->icon('heroicon-o-shield-exclamation')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Suspendre le compte')
                        ->modalDescription('Cette action va désactiver ET désapprouver le compte. L\'utilisateur ne pourra plus se connecter et perdra tous ses privilèges.')
                        ->modalSubmitActionLabel('Suspendre')
                        ->action(function ($record) {
                            $record->update([
                                'is_active' => false,
                                'statut_approbation' => false,
                            ]);

                            Notification::make()
                                ->title('Compte suspendu')
                                ->body("Le compte de {$record->name} {$record->prenom} a été suspendu avec succès.")
                                ->color('danger')
                                ->send();
                        }),
                        // ->visible(fn ($record) => $record->is_active || $record->statut_approbation)
                        // ->hidden(fn () => ! auth()->user()->can('suspend_users')), // Optionnel: vérification de permission

                    // Action pour réactiver complètement
                    Action::make('reactivate_account')
                        ->label('Réactiver complètement')
                        ->icon('heroicon-o-shield-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Réactiver le compte')
                        ->modalDescription('Cette action va activer ET approuver le compte. L\'utilisateur retrouvera tous ses privilèges.')
                        ->modalSubmitActionLabel('Réactiver')
                        ->action(function ($record) {
                            $record->update([
                                'is_active' => true,
                                'statut_approbation' => true,
                            ]);

                            Notification::make()
                                ->title('Compte réactivé')
                                ->body("Le compte de {$record->name} {$record->prenom} a été réactivé avec succès.")
                                ->color('success')
                                ->send();
                        })
                        // ->visible(fn ($record) => ! $record->is_active || ! $record->statut_approbation)
                        // ->hidden(fn () => ! auth()->user()->can('reactivate_users')), // Optionnel: vérification de permission
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->size('sm')
                    ->color('gray')
                    ->button(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}
