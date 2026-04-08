<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Tables;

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

class TypeLivrableEntrepreneursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('libelle')
                    ->label('Libelle'),
                IconColumn::make('est_obligatoire')
                    ->label('Livrable Obligatoire')
                    ->boolean(),
                TextColumn::make('niveau_concerne')
                    ->label('Niveau concerné')
                    ->badge(),
                TextColumn::make('note_max')
                    ->label('Note Max'),
                TextColumn::make('note_min_validation')
                    ->label('Note Min Validation'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('obligatoire')
                    ->label('Rendre obligatoire')
                    ->action(fn ($record) => $record->update(['est_obligatoire' => ! $record->est_obligatoire]))
                    ->color('info')
                    ->button(),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])->button()
                    ->icon(Heroicon::OutlinedEllipsisVertical)
                    ->label('Autres actions')
                    ->color('primary'),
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
