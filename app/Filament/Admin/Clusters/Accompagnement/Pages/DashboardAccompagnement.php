<?php

namespace App\Filament\Admin\Clusters\Accompagnement\Pages;

use App\Filament\Admin\Clusters\Accompagnement\AccompagnementCluster;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class DashboardAccompagnement extends Page
{
    protected string $view = 'filament.admin.clusters.accompagnement.pages.dashboard-accompagnement';

    // protected static ?string $cluster = AccompagnementCluster::class;
    protected static BackedEnum|string|null $navigationIcon = Heroicon::PresentationChartBar;

    protected static ?string $title = 'Dashboard Accompagnement';

    public function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement\AccompagnementQuickActionsWidget::class,
            \App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement\AccompagnementStatsWidget::class,
            \App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement\DemandesParStatutWidget::class,
        ];
    }
}
