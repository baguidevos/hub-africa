<?php

namespace App\Filament\Clusters\Evenement\Resources\Activites\Tables;

use App\Actions\ActiviteActions\CreateActiviteAction;
use App\Actions\ActiviteActions\UpdateActiviteAction;
use App\Filament\Clusters\Evenement\Resources\Activites\Schemas\ActiviteForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('evenement.titre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('titre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('date_debut')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('date_fin')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('lieu')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('evenement')
                    ->relationship('evenement', 'titre'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->schema(fn(Schema $schema) => ActiviteForm::configure($schema))
                    ->action(fn (array $data, $record) => UpdateActiviteAction::update($data, $record)
                    ),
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
