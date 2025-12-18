<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Tables;

use App\Models\DemandeAccompagnement;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Html;
use Filament\Support\Icons\Heroicon;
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
                    ->numeric()
                    ->sortable(),
                TextColumn::make('programmeAccompagnement.nom_du_programme')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('statut_demande'),
                TextColumn::make('commentaire')->limit(5, '  ...plus'),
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
                Action::make('Voir_evalution')
                ->label('Evalutaion')
                ->modalContent( fn($record) => view('components.lire_notation', ['notation'=>  $record->notation]))
                ->modalSubmitAction(false)
                ->button()
                ->disabled(fn($record) => $record->notation ?? true)
                ->color('roseperso')
                ->icon(Heroicon::NumberedList)
                ->modalCancelActionLabel('Fermer'),
                ViewAction::make(),
                EditAction::make(),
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
