<?php

namespace App\Filament\Coachs\Pages;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use Filament\Pages\Dashboard;

class CoachDashboard extends Dashboard
{
    use AccessResourceTrait;

    protected string $view = 'filament.coachs.pages.coach-dashboard';

    public function getSubheading(): ?string
    {
        return 'Gérez vos projets et suivez votre accompagnement';
    }

    /**
     * Définir le nombre de colonnes de la grille
     */
    public function getColumns(): array
    {
        return [
            'md' => 2,
            'xl' => 4,
        ];
    }

    public function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Coachs\Widgets\CoachGreetingWidget::class,
            \App\Filament\Coachs\Widgets\CoachStatsWidget::class,
            \App\Filament\Coachs\Widgets\CoachProjectsBySectorChart::class,
            \App\Filament\Coachs\Widgets\CoachEntrepreneursTableWidget::class,
        ];
    }
}
