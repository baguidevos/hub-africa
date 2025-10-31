<?php

namespace App\Filament\Coachs\Widgets;

use App\Models\Entrepreneur;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CoachEntrepreneursTableWidget extends TableWidget
{

    public static function canView(): bool
    {
        $user = Auth::user();
        return $user && $user->isCoach();
    }

    //  protected int|string|array $columnSpan = [
    //     'md' => 2,
    //     'xl' => 2,
    // ];
    public function table(Table $table): Table
    {
        $coach = Auth::user();

        return $table
        ->deferLoading()
        ->heading('Les derneirs entrepreneurs suivis')
            ->query(
                fn() => Entrepreneur::query()
                    ->whereHas('projet', function($query) use ($coach) {
                        $query->whereHas('users', function($q) use ($coach) {
                            $q->where('users.id', $coach->id);
                        });
                    })
                    ->with(['projet'])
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
                    ->icon('heroicon-m-envelope'),

                TextColumn::make('projet_count')
                    ->label('Nb Projets')
                    ->counts('projet')
                    ->badge()
                    ->color('success'),

                TextColumn::make('projet.nom_du_projet')
                    ->label('Projet Principal')
                    ->limit(30)
                    ->tooltip(function (Entrepreneur $record): ?string {
                        return $record->projet->first()?->nom_du_projet;
                    }),
            ])
            ->defaultSort('nom')
            ->paginated([10, 25, 50]);
    }
}
