<?php

namespace App\Filament\Sae\Widgets;

use App\Models\Entrepreneur;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Auth;

class RecentEntrepreneursTable extends TableWidget
{
    protected ?string $pollingInterval = null;

    protected static ?string $heading = 'Entrepreneurs Récents';

    protected static ?int $sort = -4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Entrepreneur::query()
                    ->where('sae_id', Auth::user()->sae_id)
                    ->latest()
                    ->limit(10)
            )
            ->headerActions([
                Action::make('refresh')
                    ->label('Actualiser')
                    ->icon('heroicon-m-arrow-path')
                    ->color('gray')
                    ->iconButton()
                    ->tooltip('Actualiser la liste')
                    ->action(fn () => null),
            ])
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('profession')
                    ->label('Profession')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Inscription')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
