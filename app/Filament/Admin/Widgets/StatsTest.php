<?php

namespace App\Filament\Admin\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsTest extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
             Stat::make('Nombre de Saes', 4)
                ->description('Les Saes')
                ->descriptionIcon(Heroicon::BuildingOffice2)
                ->color('success'),
            Stat::make('Projets', 140)
                ->description('Nombre total de projet accompagné')
                ->descriptionIcon(Heroicon::DocumentCheck)
                ->color('info'),
            Stat::make('Coachs', 6)
                ->description('Nombre de coachs')
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color('success'),
        ];
    }
}
