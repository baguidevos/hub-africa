<?php

namespace App\Filament\Partenaire\Resources\Saes\Tables;

use App\Filament\Partenaire\Resources\Saes\SaeResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SaesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logoUrl')
                    ->circular(),
                TextColumn::make('nom_sae')
                    ->label('Nom SAE')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nom_universite')
                    ->label('Université')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email_sae')
                    ->label('Email')
                    ->copyable()
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('documents')
                    ->label('Voir les documents')
                    ->button()
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->color(Color::Emerald)
                    ->url(fn($record) => SaeResource::getUrl('documents', ['record' => $record])),

            ])
            ->toolbarActions([


            ]);
    }
}
