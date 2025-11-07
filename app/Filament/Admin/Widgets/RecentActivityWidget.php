<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Entrepreneur;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RecentActivityWidget extends TableWidget
{
   protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Entrepreneur::query()
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('nom')
                    ->label('Entrepreneur')
                    ->formatStateUsing(fn ($record) => $record?->nom . ' ' . $record?->prenom)
                    ->searchable(),

                TextColumn::make('email')
                    ->icon('heroicon-m-envelope'),

                TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->date()
                    ->sortable(),
            ]);
    }
}
