<?php

namespace App\Filament\Admin\Resources\Notations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NotationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('demandeAccompagnement.entrepreneur.nom')
                    ->label('Entrepreneur')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('demandeAccompagnement.programmeAccompagnement.nom_du_programme')
                    ->label('Programme')
                    ->searchable()
                    ->sortable()
                    ->limit(30, '...plus'),

                TextColumn::make('score')
                    ->label('Score')
                    ->badge()
                    ->color(fn (string $state): string => match ((int) $state) {
                        1, 2 => 'danger',
                        3 => 'warning',
                        4, 5 => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => $state.'/20')
                    ->sortable(),

                TextColumn::make('feedback')
                    ->label('Feedback')
                    ->markdown()
                    ->limit(50, '...plus')
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }

                        return $state;
                    }),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //                SelectFilter::make('score')
                //                    ->label('Score')
                //                    ->options([
                //                        1 => '1 - 10',
                //                        2 => '2 - 15',
                //                        3 => '3 - Satisfaisant',
                //                        4 => '4 - Bien',
                //                        5 => '5 - Excellent',
                //                    ]),

                SelectFilter::make('demande_accompagnement_id')
                    ->label('Programme')
                    ->relationship('demandeAccompagnement.programmeAccompagnement', 'nom_du_programme'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
