<?php

namespace App\Filament\Admin\Clusters\Projets\Pages;

use App\Filament\Admin\Clusters\Projets\ProjetsCluster;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class DashboardProjets extends Page
{
    protected string $view = 'filament.admin.clusters.projets.pages.dashboard-projets';

    // protected static ?string $cluster = ProjetsCluster::class;
    protected static BackedEnum|string|null $navigationIcon = Heroicon::ChartBar;

    protected static ?string $title = 'Dashboard Projets';

    public function getHeaderWidgets(): array
    {
        return [
            // \App\Filament\Admin\Clusters\Projets\Widgets\Projets\ProjetsQuickActionsWidget::class,
            \App\Filament\Admin\Clusters\Projets\Widgets\Projets\ProjetsStatsWidget::class,
            \App\Filament\Admin\Clusters\Projets\Widgets\Projets\ProjetsParSecteurWidget::class,
            \App\Filament\Admin\Clusters\Projets\Widgets\Projets\ProjetsParEtapeWidget::class,
        ];
    }
}
