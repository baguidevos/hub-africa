<?php

namespace App\Filament\Admin\Clusters\Projets\Widgets\Projets;

use App\Models\Entrepreneur;
use App\Models\Projet;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class ProjetsStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalProjets = Projet::count();
        $projetsAvecFonds = Projet::where('a_leve_des_fonds', true)->count();
        $totalLeveeFonds = Projet::sum('montant_levee_fonds');

        $entrepreneursParPays = Entrepreneur::select('pays_residence', DB::raw('count(*) as total'))
            ->groupBy('pays_residence')
            ->orderByDesc('total')
            ->first();

        return [
            Stat::make('Total Projets', $totalProjets)
                ->description(($projetsAvecFonds ?? 0) . ' ont levé des fonds')
                ->color('primary'),

            Stat::make('Levée de Fonds Totale', number_format($totalLeveeFonds ?? 0, 0, ',', ' ') . ' FCFA')
                ->description('Montant total levé')
                ->color('success'),

            Stat::make('Pays Principal', $entrepreneursParPays?->pays_residence ?? 'N/A')
                ->description($entrepreneursParPays?->total . ' entrepreneurs')
                ->color('info'),
        ];
    }
}
