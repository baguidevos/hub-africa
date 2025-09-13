<?php

namespace App\Filament\Resources\CoursResource\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom_du_cours'),

                TextColumn::make('resume_du_cours')
                    ->label('Cours')
                    ->formatStateUsing(fn($state) => str($state)->limit(100))
                ->markdown(),

//                TextColumn::make('ressources_du_cours'),

                IconColumn::make('est_public')
                ->boolean(),

                TextColumn::make('etape_accompagnement'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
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
