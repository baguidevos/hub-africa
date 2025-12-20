<?php

namespace App\Filament\Resources\FormResponses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FormResponsesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('form.title')
                    ->label('Formulaire')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('entrepreneur.nom_complet')
                    ->label('Entrepreneur')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('respondent_name')
                    ->label('Nom du répondant')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('respondent_email')
                    ->label('Email du répondant')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('submitted_at')
                    ->label('Soumis le')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_complete')
                    ->label('Complet')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('form_id')
                    ->relationship('form', 'title')
                    ->label('Filtrer par formulaire'),
                TernaryFilter::make('is_complete')
                    ->label('Statut de complétion'),
            ])
            ->recordActions([
                // ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
