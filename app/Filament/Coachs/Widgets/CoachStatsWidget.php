<?php

namespace App\Filament\Coachs\Widgets;

use App\Models\Entrepreneur;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class CoachStatsWidget extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        $user = Auth::user();

        return $user && $user->isCoach();
    }

    protected function getStats(): array
    {
        $coach = Auth::user();

        // Nombre total de projets accompagnés
        $nbProjets = $coach->projets()->count();

        // Nombre d'entrepreneurs
        $nbEntrepreneurs = Entrepreneur::whereHas('projet', function ($query) use ($coach) {
            $query->whereHas('users', function ($q) use ($coach) {
                $q->where('users.id', $coach->id);
            });
        })->count();

        // Projets actifs (exemple : ceux avec etape_actuelle non null)
        $projetsActifs = $coach->projets()
            ->whereNotNull('etape_actuelle')
            ->count();

        return [
            Stat::make('Projets Accompagnés', $nbProjets)
                ->description('Total de projets suivis')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('Entrepreneurs', $nbEntrepreneurs)
                ->description('Entrepreneurs que vous accompagnez')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Projets Actifs', $projetsActifs)
                ->description('En cours d\'accompagnement')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),
        ];
    }
}
