<?php

namespace App\Filament\Admin\Clusters\Projets\Widgets\Projets;

use App\Models\Projet;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProjetsParSecteurWidget extends ChartWidget
{

   protected ?string $heading = 'Projets par Secteur';
    // protected int | string | array $columnSpan = 2;

    protected function getData(): array
    {
        $data = Projet::select('domaine_projet', DB::raw('count(*) as total'))
            ->whereNotNull('domaine_projet')
            ->groupBy('domaine_projet')
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Nombre de projets',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#3b82f6', '#10b981', '#f59e0b',
                        '#8b5cf6', '#ec4899', '#14b8a6',
                    ],
                ],
            ],
            'labels' => $data->pluck('domaine_projet')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
