<?php

namespace App\Filament\Partenaire\Widgets;

use App\Models\Entrepreneur;
use App\Models\Projet;
use App\Models\Sae;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PartenaireStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalEntrepreneurs = Entrepreneur::count();
        $totalProjets = Projet::count();
        $totalSae = Sae::count();

        return [
            Stat::make('Entrepreneurs', $totalEntrepreneurs)
                ->description('Total des entrepreneurs sur la plateforme')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Projets', $totalProjets)
                ->description('Total des projets enregistrés')
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color('primary'),

            Stat::make('SAE', $totalSae)
                ->description('Structures d\'accompagnement')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('warning'),
        ];
    }
}
