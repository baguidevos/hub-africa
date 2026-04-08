<?php

namespace App\Filament\Sae\Widgets;

use App\Models\Projet;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class ProjetsSecteurChart extends ChartWidget
{
    protected ?string $heading = 'Répartition des Projets par Secteur';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 2;
    // protected int | string | array $columnSpan = [
    //     'md' => 6,
    //     'xl' => 4,
    // ];

    protected function getData(): array
    {
        // Grouper les projets par secteur d'activité
        $projets = Projet::whereHas('entrepreneur', fn ($q) => $q->where('sae_id', Auth::user()->sae_id))
            ->selectRaw('domaine_projet, COUNT(*) as count')
            ->groupBy('domaine_projet')
            ->pluck('count', 'domaine_projet')
            ->toArray();

        $colors = [
            '#3B82F6',
            '#EF4444',
            '#10B981',
            '#F59E0B',
            '#8B5CF6',
            '#EC4899',
            '#06B6D4',
            '#84CC16',
        ];

        return [
            'datasets' => [
                [
                    'data' => array_values($projets),
                    'backgroundColor' => array_slice($colors, 0, count($projets)),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => array_keys($projets),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
