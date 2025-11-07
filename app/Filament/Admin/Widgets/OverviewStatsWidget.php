<?php
namespace App\Filament\Admin\Widgets;

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\Evenement;
use App\Models\Projet;
use App\Models\Sae;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStatsWidget extends StatsOverviewWidget
{

   protected static ?int $sort = 2;

     protected function getStats(): array
    {
        $totalEntrepreneurs = Entrepreneur::count();
        $totalCoachs = User::where('type_user_id', 2)->count();
        $totalProjets = Projet::count();
        $totalSae = Sae::count();

        $newThisMonth = Entrepreneur::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $demandesEnAttente = DemandeAccompagnement::where('statut_demande', 'en_attente')->count();

        $evenementsAvenir = Evenement::where('date_debut', '>', now())
            ->where('statut', 'publie')
            ->count();

        $projetsAvecFonds = Projet::where('a_leve_des_fonds', true)->count();

        return [
            Stat::make('Entrepreneurs', $totalEntrepreneurs ?? 0)
                ->description("$newThisMonth nouveaux ce mois")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Coachs', $totalCoachs ?? 0)
                ->description('Actifs sur la plateforme')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Projets', $totalProjets ?? 0)
                ->description("$projetsAvecFonds ont levé des fonds")
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),

            Stat::make('SAE', $totalSae ?? 0)
                ->description('Structures enregistrées')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('warning'),

            Stat::make('Demandes en attente', $demandesEnAttente ?? 0)
                ->description('À traiter')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),

            Stat::make('Événements à venir', $evenementsAvenir ?? 0)
                ->description('Prochainement')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),
        ];
    }
}
