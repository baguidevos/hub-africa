<?php

namespace App\Filament\Coachs\Widgets;

use App\Models\Projet;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CoachProjectsBySectorChart extends ChartWidget
{
    protected ?string $heading = 'Répartition des Projets par Secteur';

    // protected int|string|array $columnSpan = [
    //     'md' => 2,
    //     'xl' => 2,
    // ];

    protected ?string $maxHeight = '350px';

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user && $user->isCoach();
    }

    protected function getData(): array
    {
        $coach = Auth::user();

        $repartition = Projet::query()
            ->whereHas('users', function ($query) use ($coach) {
                $query->where('users.id', $coach->id);
            })
            ->select('domaine_projet', DB::raw('count(*) as total'))
            ->groupBy('domaine_projet')
            ->get();

        $labels = $repartition->pluck('domaine_projet')->map(function ($domaine) {
            return $domaine ?: 'Non défini';
        })->toArray();

        $data = $repartition->pluck('total')->toArray();

        // Couleurs pour le graphique
        $colors = [
            'rgb(59, 130, 246)',  // Bleu
            'rgb(16, 185, 129)',  // Vert
            'rgb(251, 146, 60)',  // Orange
            'rgb(139, 92, 246)',  // Violet
            'rgb(236, 72, 153)',  // Rose
            'rgb(245, 158, 11)',  // Ambre
            'rgb(20, 184, 166)',  // Teal
            'rgb(239, 68, 68)',   // Rouge
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Nombre de projets',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($data)),
                    'borderWidth' => 1,
                    'borderColor' => '#fff',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // ou 'pie' ou 'bar'
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'maintainAspectRatio' => true,
        ];
    }
}
