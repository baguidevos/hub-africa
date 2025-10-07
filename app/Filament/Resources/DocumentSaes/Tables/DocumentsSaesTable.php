<?php

namespace App\Filament\Resources\DocumentSaes\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DocumentsSaesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Auteur'),
                TextColumn::make('type_de_document.libelle')
                    ->label('Type de document')
                    ->formatStateUsing(fn($record) => $record->type_de_document->libelle),
                TextColumn::make('titre_document')
                    ->label('Titre du document'),
                IconColumn::make('est_public')
                    ->boolean(),
                TextColumn::make('chemin_document')
                    ->label('Le chemin de l\'image'),
                TextColumn::make('lien_drive')
                    ->label('Lien drive')
                    ->formatStateUsing(fn($record) => $record->lien_drive ?? 'N/A'),

            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('switch')
                    ->label(fn($record) => $record->est_public ? 'Rendre non public' : 'Rendre public')
                    ->color(fn($record) => $record->est_public ? 'success' : 'info')
                    ->button()
                    ->action(fn($record) => $record->est_public ? $record->update(['est_public' => false]) : $record->update(['est_public' => true])),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make()
                        ->action(function ($record) {
                            Storage::disk('public')->delete($record->chemin_document);
                            return $record->delete();
                        }),
                ])->label('Autres')
                    ->button()
                    ->icon(Heroicon::OutlinedAdjustmentsVertical)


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
