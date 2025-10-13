<?php

namespace App\Filament\Admin\Resources\Projets\Pages;

use App\Filament\Admin\Resources\Projets\ProjetResource;
use App\Models\Projet;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ListProjets extends ListRecords
{
    protected static string $resource = ProjetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    // public function getTabs(): array
    // {
    //     $query = Projet::query();
    //     return [
    //             Tab::make('all')
    //                 ->label('Tous les projets')
    //                 ->badge($query->count()),

    //             Tab::make('ideation')
    //                 ->label('Idéation')
    //                 ->modifyQueryUsing(fn () => $query->where('etape_actuelle', 'Idéation'))
    //                 ->badge($query->where('etape_actuelle', 'Idéation')->count())
    //                 ->badgeColor('gray'),

    //             Tab::make('validation')
    //                 ->label('Validation')
    //                 ->modifyQueryUsing(fn () => $query->where('etape_actuelle', 'Validation'))
    //                 ->badge($query->where('etape_actuelle', 'Validation')->count())
    //                 ->badgeColor('warning'),

    //             Tab::make('developpement')
    //                 ->label('Développement')
    //                 ->modifyQueryUsing(fn () => $query->where('etape_actuelle', 'Développement'))
    //                 ->badge($query->where('etape_actuelle', 'Développement')->count())
    //                 ->badgeColor('info'),

    //             Tab::make('commercialisation')
    //                 ->label('Commercialisation')
    //                 ->modifyQueryUsing(fn () => $query->where('etape_actuelle', 'Commercialisation'))
    //                 ->badge($query->where('etape_actuelle', 'Commercialisation')->count())
    //                 ->badgeColor('success'),

    //             Tab::make('expansion')
    //                 ->label('Expansion')
    //                 ->modifyQueryUsing(fn () => $query->where('etape_actuelle', 'Expansion'))
    //                 ->badge($query->where('etape_actuelle', 'Expansion')->count())
    //                 ->badgeColor('primary'),

    //             Tab::make('finances')
    //                 ->label('Avec financement')
    //                 ->modifyQueryUsing(fn () => $query->where('a_leve_des_fonds', true))
    //                 ->badge($query->where('a_leve_des_fonds', true)->count())
    //                 ->badgeColor('success'),

    //             Tab::make('sans_financement')
    //                 ->label('Sans financement')
    //                 ->modifyQueryUsing(fn () => $query->where('a_leve_des_fonds', false))
    //                 ->badge($query->where('a_leve_des_fonds', false)->count())
    //                 ->badgeColor('danger'),

    //             Tab::make('recent')
    //                 ->label('Récents (30j)')
    //                 ->modifyQueryUsing(fn () =>
    //                     $query->where('created_at', '>=', now()->subDays(30))
    //                 )
    //                 ->badge($query->where('created_at', '>=', now()->subDays(30))->count())
    //                 ->badgeColor('info'),
    //         ];
    // }

        public function getTabs(): array
    {
        $now = now();

        // 🔹 Une seule requête groupée par étape + financement
        $rawStats = DB::table('projets')
            ->selectRaw("
                etape_actuelle,
                a_leve_des_fonds,
                COUNT(*) as total,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as recent_count
            ", [$now->subDays(30)])
            ->groupBy('etape_actuelle', 'a_leve_des_fonds')
            ->get();

        // 🔹 Transformation en tableau exploitable
        $stats = [
            'all' => $rawStats->sum('total'),
            'recent' => $rawStats->sum('recent_count'),
            'ideation' => $rawStats->where('etape_actuelle', 'Idéation')->sum('total'),
            'validation' => $rawStats->where('etape_actuelle', 'Validation')->sum('total'),
            'developpement' => $rawStats->where('etape_actuelle', 'Développement')->sum('total'),
            'commercialisation' => $rawStats->where('etape_actuelle', 'Commercialisation')->sum('total'),
            'expansion' => $rawStats->where('etape_actuelle', 'Expansion')->sum('total'),
            'finances' => $rawStats->where('a_leve_des_fonds', true)->sum('total'),
            'sans_financement' => $rawStats->where('a_leve_des_fonds', false)->sum('total'),
        ];

        // 🔹 Construction des tabs sans exécuter aucune requête supplémentaire
        return [
            Tab::make('all')
                ->label('Tous les projets')
                ->badge($stats['all']),

            Tab::make('ideation')
                ->label('Idéation')
                ->modifyQueryUsing(fn ($query) => $query->where('etape_actuelle', 'Idéation'))
                ->badge($stats['ideation'])
                ->badgeColor('gray'),

            Tab::make('validation')
                ->label('Validation')
                ->modifyQueryUsing(fn ($query) => $query->where('etape_actuelle', 'Validation'))
                ->badge($stats['validation'])
                ->badgeColor('warning'),

            Tab::make('developpement')
                ->label('Développement')
                ->modifyQueryUsing(fn ($query) => $query->where('etape_actuelle', 'Développement'))
                ->badge($stats['developpement'])
                ->badgeColor('info'),

            Tab::make('commercialisation')
                ->label('Commercialisation')
                ->modifyQueryUsing(fn ($query) => $query->where('etape_actuelle', 'Commercialisation'))
                ->badge($stats['commercialisation'])
                ->badgeColor('success'),

            Tab::make('expansion')
                ->label('Expansion')
                ->modifyQueryUsing(fn ($query) => $query->where('etape_actuelle', 'Expansion'))
                ->badge($stats['expansion'])
                ->badgeColor('primary'),

            Tab::make('finances')
                ->label('Avec financement')
                ->modifyQueryUsing(fn ($query) => $query->where('a_leve_des_fonds', true))
                ->badge($stats['finances'])
                ->badgeColor('success'),

            Tab::make('sans_financement')
                ->label('Sans financement')
                ->modifyQueryUsing(fn ($query) => $query->where('a_leve_des_fonds', false))
                ->badge($stats['sans_financement'])
                ->badgeColor('danger'),

            Tab::make('recent')
                ->label('Récents (30j)')
                ->modifyQueryUsing(fn ($query) => $query->where('created_at', '>=', now()->subDays(30)))
                ->badge($stats['recent'])
                ->badgeColor('info'),
        ];
    }

    // public function getTabs(): array
    // {
    //     // Une seule requête pour récupérer toutes les statistiques
    //     $stats = Projet::query()
    //         ->selectRaw('
    //         COUNT(*) as total,
    //         SUM(CASE WHEN etape_actuelle = "Idéation" THEN 1 ELSE 0 END) as ideation_count,
    //         SUM(CASE WHEN etape_actuelle = "Validation" THEN 1 ELSE 0 END) as validation_count,
    //         SUM(CASE WHEN etape_actuelle = "Développement" THEN 1 ELSE 0 END) as developpement_count,
    //         SUM(CASE WHEN etape_actuelle = "Commercialisation" THEN 1 ELSE 0 END) as commercialisation_count,
    //         SUM(CASE WHEN etape_actuelle = "Expansion" THEN 1 ELSE 0 END) as expansion_count,
    //         SUM(CASE WHEN a_leve_des_fonds = 1 THEN 1 ELSE 0 END) as avec_financement_count,
    //         SUM(CASE WHEN a_leve_des_fonds = 0 THEN 1 ELSE 0 END) as sans_financement_count,
    //         SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as recent_count
    //     ', [now()->subDays(30)])
    //         ->first();

    //     return [
    //         Tab::make('all')
    //             ->label('Tous les projets')
    //             ->badge($stats->total),

    //         Tab::make('ideation')
    //             ->label('Idéation')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('etape_actuelle', 'Idéation'))
    //             ->badge($stats->ideation_count)
    //             ->badgeColor('gray'),

    //         Tab::make('validation')
    //             ->label('Validation')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('etape_actuelle', 'Validation'))
    //             ->badge($stats->validation_count)
    //             ->badgeColor('warning'),

    //         Tab::make('developpement')
    //             ->label('Développement')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('etape_actuelle', 'Développement'))
    //             ->badge($stats->developpement_count)
    //             ->badgeColor('info'),

    //         Tab::make('commercialisation')
    //             ->label('Commercialisation')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('etape_actuelle', 'Commercialisation'))
    //             ->badge($stats->commercialisation_count)
    //             ->badgeColor('success'),

    //         Tab::make('expansion')
    //             ->label('Expansion')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('etape_actuelle', 'Expansion'))
    //             ->badge($stats->expansion_count)
    //             ->badgeColor('primary'),

    //         Tab::make('finances')
    //             ->label('Avec financement')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('a_leve_des_fonds', true))
    //             ->badge($stats->avec_financement_count)
    //             ->badgeColor('success'),

    //         Tab::make('sans_financement')
    //             ->label('Sans financement')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('a_leve_des_fonds', false))
    //             ->badge($stats->sans_financement_count)
    //             ->badgeColor('danger'),

    //         Tab::make('recent')
    //             ->label('Récents (30j)')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('created_at', '>=', now()->subDays(30))
    //             )
    //             ->badge($stats->recent_count)
    //             ->badgeColor('info'),
    //     ];
    // }
}
