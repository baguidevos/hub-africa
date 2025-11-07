<?php
namespace App\Filament\Admin\Clusters\Projets\Widgets\Projets;

use App\Models\Projet;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProjetsParEtapeWidget extends ChartWidget
{
     protected ?string $heading = 'Projets par Étape';
    // protected int | string | array $columnSpan = 2;


    protected function getData(): array
    {
        $data = Projet::select('etape_actuelle', DB::raw('count(*) as total'))
            ->whereNotNull('etape_actuelle')
            ->groupBy('etape_actuelle')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Projets',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => ['#3b82f6', '#10b981', '#f59e0b', '#ec4899'],
                ],
            ],
            'labels' => $data->pluck('etape_actuelle')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
