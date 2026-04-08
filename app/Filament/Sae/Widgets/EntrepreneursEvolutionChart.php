<?php

namespace App\Filament\Sae\Widgets;

use App\Models\Entrepreneur;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class EntrepreneursEvolutionChart extends ChartWidget
{
    // protected ?string $heading = 'Entrepreneurs Evolution Chart';

    protected ?string $heading = 'Évolution des Inscriptions Entrepreneurs';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 2;

    //  protected int | string | array $columnSpan = [
    //     'md' => 2,
    //     'xl' => 2,
    // ];

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // Récupérer les données des 12 derniers mois
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = Entrepreneur::where('sae_id', Auth::user()->sae_id)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $data[] = $count;
            $labels[] = $date->format('M Y');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Nouveaux Entrepreneurs',
                    'data' => $data,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
