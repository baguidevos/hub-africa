<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DocumentsSaesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('titre_document')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('typeDocumentSae.libelle')
                    ->label('Type de document')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Utilisateur')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('est_public')
                    ->label('Public')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('sae_id')
                    ->label('SAE')
                    ->relationship('sae', 'nom_sae'),

                SelectFilter::make('type_document_sae_id')
                    ->label('Type de document')
                    ->relationship('typeDocumentSae', 'libelle'),

                TernaryFilter::make('est_public')
                    ->label('Document public'),
            ])
            ->recordActions([
                Action::make('switch')
                    ->label(fn($record) => $record->est_public ? 'Rendre non public' : 'Rendre public')
                    ->color(fn($record) => $record->est_public ? 'danger' : 'success')
                    ->button()
                    ->action(fn($record) => $record->est_public ? $record->update(['est_public' => false]) : $record->update(['est_public' => true])),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->action(function ($record) {
                        Storage::disk('public')->delete($record->chemin_document);
                        return $record->delete();
                    }),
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
