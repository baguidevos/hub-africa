<?php

namespace App\Filament\Coachs\Widgets;

use App\Models\Sae;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class MySecondarySaesTableWidget extends BaseWidget
{
    protected static ?string $heading = 'Mes SAEs Secondaires';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $user = Auth::user();

        return $table
            ->query(
                $user->saesSecondaires()->getQuery()
            )
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->state(fn($record) => $record->logoUrl)
                    ->disk('public')
                    ->circular()
                    ->label('Logo'),
                Tables\Columns\TextColumn::make('nom_sae')
                    ->label('Nom de la SAE')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom_universite')
                    ->label('Université')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\IconColumn::make('is_active')
                //     ->label('Statut')
                //     ->boolean()
                //     ->trueIcon('heroicon-o-check-circle')
                //     ->falseIcon('heroicon-o-clock')
                //     ->trueColor('success')
                //     ->falseColor('warning')
                //     ->getStateUsing(fn($record) => $record->is_active),
                Tables\Columns\TextColumn::make('is_active')
                    ->label('État')
                    ->formatStateUsing(fn(bool $state): string => $state ? 'Actif' : 'En attente')
                    ->badge()
                    ->color(fn(bool $state): string => $state ? 'success' : 'warning'),
            ])
            ->emptyStateHeading('Aucune SAE secondaire pour le moment.');
    }
}
