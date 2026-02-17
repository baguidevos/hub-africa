<?php

namespace App\Filament\Entrepreneur\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EntrepreneurStatsWidget extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return auth()->guard('entrepreneur')->check();
    }

    protected function getStats(): array
    {
        $entrepreneur = auth()->guard('entrepreneur')->user();

        // Nombre de projets de l'entrepreneur
        $nbProjets = $entrepreneur->projet()->count();

        // Récupérer le coach
        $coach = User::whereHas('projets', function ($query) use ($entrepreneur) {
            $query->where('projets.id', $entrepreneur->projet?->id);
        })->first();

        $nbProjetsCoach = $coach ? $coach->projets()->count() : 0;

        return [
            Stat::make('Mes Projets', $nbProjets)
                ->description('Projets que vous avez créés')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),

            Stat::make('Projets du Coach', $nbProjetsCoach)
                ->description('Total des projets de votre coach')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
