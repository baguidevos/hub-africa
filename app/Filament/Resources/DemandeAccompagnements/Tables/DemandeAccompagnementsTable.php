<?php

namespace App\Filament\Resources\DemandeAccompagnements\Tables;

use App\Helper\CompoenentHelper;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Html;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DemandeAccompagnementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entrepreneur.nom')
                    ->sortable(),
                TextColumn::make('programmeAccompagnement.nom_du_programme')
                    ->sortable(),
                CompoenentHelper::htmlTableColumn('commentaire'),
                IconColumn::make('statut_acceptation')
                    ->toggleable()
                    ->boolean(),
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
                //                ViewAction::make(),
                Action::make('Accepter')
                    ->button()
                    ->color(fn($record) => $record->statut_acceptation ? 'danger' : 'success')
                    ->label(fn($record) => $record->statut_acceptation ? 'Refuser' : 'Accepter')
                    ->action(function ($record) {
                        $record->statut_acceptation ? $record->update(['statut_acceptation' => false]) : $record->update(['statut_acceptation' => true]);

                        Notification::make("{$record->id}")
                        ->title('Demande Accepté')
                        ->body("Invitation a rejoindre la cohorte")
                        ->sendToDatabase($record->entrepreneur);
                    }),
                Action::make('Lire la demande')
                    ->label('Demande')
                    ->modalHeading(fn($record) => "Demande d'accompagnement de {$record->entrepreneur->nom}")
                    ->modalSubmitAction(false)
                    ->slideOver()
                    ->schema([
                        ViewEntry::make('demande_slider')
                            ->view('components.lire_demande_vue', fn($record) => compact('record'))
                    ])->button(),
                //                EditAction::make(),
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
