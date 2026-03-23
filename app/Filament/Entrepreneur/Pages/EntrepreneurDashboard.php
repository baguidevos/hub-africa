<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class EntrepreneurDashboard extends Dashboard
{
    use AccessEntrepreneurResourceTrait;
    protected string $view = 'filament.entrepreneur.pages.entrepreneur-dashboard';

    protected function getHeaderWidgets(): array
    {
        $user = Auth::guard('entrepreneur')->user();

        if (!$user?->statut_approbation) {
            return [
                \App\Filament\Entrepreneur\Widgets\EntrepreneurGreetingWidget::class,
            ];
        }

        return [
            \App\Filament\Entrepreneur\Widgets\EntrepreneurGreetingWidget::class,
            \App\Filament\Entrepreneur\Widgets\EntrepreneurStatsWidget::class,
            \App\Filament\Entrepreneur\Widgets\EntrepreneurCoachInfoWidget::class,
            \App\Filament\Entrepreneur\Widgets\EntrepreneurSaeInfoWidget::class,
        ];
    }

    /**
     * Personnaliser le sous-titre selon le rôle
     */
    public function getSubheading(): string|null
    {
        return 'Gérez vos projets et suivez votre accompagnement !';
    }
}
