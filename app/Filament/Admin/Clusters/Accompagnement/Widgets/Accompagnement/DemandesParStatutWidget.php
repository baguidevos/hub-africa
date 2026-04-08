<?php

namespace App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement;

use App\Models\DemandeAccompagnement;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DemandesParStatutWidget extends ChartWidget
{
    protected ?string $heading = 'Demandes par Statut';

    protected function getData(): array
    {
        $data = DemandeAccompagnement::select('statut_demande', DB::raw('count(*) as total'))
            ->groupBy('statut_demande')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Demandes',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => ['#ef4444', '#10b981', '#f59e0b'],
                ],
            ],
            'labels' => $data->pluck('statut_demande')->map(function ($statut) {
                return match ($statut) {
                    'en_attente' => 'En Attente',
                    'acceptee' => 'Acceptée',
                    'refusee' => 'Refusée',
                    default => $statut,
                };
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
