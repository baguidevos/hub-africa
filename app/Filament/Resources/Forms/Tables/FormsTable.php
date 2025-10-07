<?php

namespace App\Filament\Resources\Forms\Tables;

use App\Filament\Resources\Forms\FormResource;
use App\Models\Form;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FormsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('uuid'),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                TextColumn::make('is_active')
                    ->badge()
                    ->label('Statut')
                    ->getStateUsing(fn (Form $record) => $record->isActive() ? 'Actif' : 'Inactif')
                    ->colors([
                        'success' => 'Actif',
                        'danger' => 'Inactif',
                    ]),

                TextColumn::make('fields_count')
                    ->label('Nb champs')
                    ->getStateUsing(fn (Form $record) => count($record->fields_definition ?? []))
                    ->alignCenter(),

                TextColumn::make('responses_count')
                    ->label('Réponses')
                    ->getStateUsing(fn (Form $record) => $record->responses()->count())
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Créé par')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('closes_at')
                    ->label('Ferme le')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Jamais'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Statut')
                    ->options([
                        '1' => 'Actif',
                        '0' => 'Inactif',
                    ]),

                Filter::make('has_responses')
                    ->label('Avec réponses')
                    ->query(fn ($query) => $query->has('responses')),

                Filter::make('closes_soon')
                    ->label('Ferme bientôt')
                    ->query(fn ($query) => $query->where('closes_at', '>', now())
                        ->where('closes_at', '<', now()->addDays(7))),
            ])
            ->recordActions([
               Action::make('preview')
                    ->label('Aperçu')
                    ->icon('heroicon-m-eye')
                    ->url(fn (Form $record): string => FormResource::getUrl('view', ['record' => $record]))
                    ->openUrlInNewTab(),

               Action::make('responses')
                    ->label('Réponses')
                    ->icon('heroicon-m-chart-bar')
                    ->url(fn (Form $record): string => route('filament.saes.resources.form-responses.index', ['form' => $record->id]))
                    ->visible(fn (Form $record) => $record->responses()->count() > 0),

               EditAction::make(),

               Action::make('duplicate')
                    ->label('Dupliquer')
                    ->icon('heroicon-m-document-duplicate')
                    ->action(function (Form $record) {
                        $newForm = $record->replicate();
                        $newForm->title = $record->title.' (Copie)';
                        $newForm->uuid = null; // Généré automatiquement
                        $newForm->save();

                        Notification::make()
                            ->title('Formulaire dupliqué avec succès')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation(),

               DeleteAction::make(),
            ])
            ->toolbarActions([
               BulkActionGroup::make([
                   DeleteBulkAction::make(),

                   BulkAction::make('activate')
                        ->label('Activer')
                        ->icon('heroicon-m-check')
                        ->action(function ($records) {
                            $records->each->update(['is_active' => true]);

                            Notification::make()
                                ->title('Formulaires activés')
                                ->success()
                                ->send();
                        }),

                   BulkAction::make('deactivate')
                        ->label('Désactiver')
                        ->icon('heroicon-m-x-mark')
                        ->action(function ($records) {
                            $records->each->update(['is_active' => false]);

                            Notification::make()
                                ->title('Formulaires désactivés')
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}
