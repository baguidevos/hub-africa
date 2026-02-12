<?php

namespace App\Filament\Sae\Resources\DocumentSaes\Tables;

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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class DocumentsSaesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre_document')
                    ->label('Titre')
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
                SelectFilter::make('type_document_sae_id')
                    ->label('Type de document')
                    ->relationship('typeDocumentSae', 'libelle', fn(Builder $query) => $query->where('sae_id', auth()->user()->sae_id)),
            ])
            ->recordActions([
                Action::make('switch')
                    ->outlined()
                    ->label(fn($record) => $record->est_public ? 'Rendre non public' : 'Rendre public')
                    ->color(fn($record) => $record->est_public ? 'danger' : 'success')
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
                    ->icon(Heroicon::OutlinedAdjustmentsVertical),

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
