<?php

namespace App\Filament\Widgets;

use App\Models\Entrepreneur;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RecentEntrepreneursTable extends TableWidget
{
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
