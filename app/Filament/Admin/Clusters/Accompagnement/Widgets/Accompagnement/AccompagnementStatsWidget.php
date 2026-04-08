<?php

namespace App\Filament\Admin\Clusters\Accompagnement\Widgets\Accompagnement;

use App\Models\AccompagnementActif;
use App\Models\DemandeAccompagnement;
use App\Models\ProgrammeAccompagnement;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AccompagnementStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $accompagnementsActifs = AccompagnementActif::where('statut', 'en_cours')?->count();
        $accompagnementsTermines = AccompagnementActif::where('statut', 'termine')?->count();

        $demandesEnAttente = DemandeAccompagnement::where('statut_demande', 'en_attente')?->count();
        $demandesAcceptees = DemandeAccompagnement::where('statut_demande', 'acceptee')?->count();

        $programmesActifs = ProgrammeAccompagnement::where('etat_de_fermeture', false)
            ->where('date_fin', '>=', now())
            ->count();

        return [
            Stat::make('Accompagnements Actifs', $accompagnementsActifs ?? 0)
                ->description("$accompagnementsTermines terminés")
                ->color('success'),

            Stat::make('Demandes en Attente', $demandesEnAttente ?? 0)
                ->description("$demandesAcceptees acceptées")
                ->color('warning'),

            Stat::make('Programmes Actifs', $programmesActifs ?? 0)
                ->description('En cours')
                ->color('info'),
        ];
    }
}
