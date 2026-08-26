<?php

namespace App\Filament\Sae\Widgets;

use App\Enums\StatutAccompagnementActifEnum;
use App\Enums\StatutDemandeEnum;
use App\Enums\TypeUserEnum;
use App\Models\AccompagnementActif;
use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SAEStatsOverview extends StatsOverviewWidget implements HasActions
{
    use InteractsWithActions;

    protected ?string $pollingInterval = null;

    protected static ?int $sort = -78;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh')
                ->label('Actualiser')
                ->icon('heroicon-m-arrow-path')
                ->color('gray')
                ->size('sm')
                ->tooltip('Actualiser les statistiques')
                ->action(fn () => $this->refreshStats()),
        ];
    }

    public function getSectionContentComponent(): Component
    {
        return Section::make()
            ->heading('Statistiques Clés')
            ->headerActions($this->getHeaderActions())
            ->schema($this->getCachedStats())
            ->columns($this->getColumns())
            ->contained(false)
            ->gridContainer();
    }

    public function refreshStats(): void
    {
        $this->cachedStats = null;
    }

    protected function getStats(): array
    {
        $sae = Auth::user()->sae;

        if (! $sae) {
            return [];
        }

        $sae->loadCount('entrepreneurs2');
        $saeId = $sae->id;

        return [
            // Performance Globale
            Stat::make(
                'Entrepreneurs Accompagnés',
                $sae->entrepreneurs2_count
            )
                ->description('Total des entrepreneurs')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->icon('heroicon-o-users'),

            Stat::make(
                'Projets Créés',
                Projet::whereHas('entrepreneur', fn ($q) => $q->where('sae_id', $saeId))->count()
            )
                ->description('Total des projets')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-light-bulb'),

            // Activité Mensuelle
            Stat::make(
                'Nouveaux Entrepreneurs',
                Entrepreneur::where('sae_id', $saeId)
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->count()
            )
                ->description('Ce mois')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->icon('heroicon-o-user-plus'),

            Stat::make(
                'Projets ce Mois',
                Projet::whereHas('entrepreneur', fn ($q) => $q->where('sae_id', $saeId))
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->count()
            )
                ->description('Nouveaux projets')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color('success')
                ->icon('heroicon-o-plus-circle'),

            // Accompagnement
            Stat::make(
                'Demandes en Cours',
                DemandeAccompagnement::where('sae_id', $saeId)
                    ->where('statut_demande', StatutDemandeEnum::En_Attente)
                    ->count()
            )
                ->description('À traiter')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make(
                'Programmes Actifs',
                ProgrammeAccompagnement::where('sae_id', $saeId)
                    ->where('etat_de_fermeture', false)
                    ->count()
            )
                ->description('En cours')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success')
                ->icon('heroicon-o-academic-cap'),

            Stat::make(
                'Coachs de la SAE',
                User::where('sae_id', $saeId)
                    ->whereHas('typeUser', fn ($q) => $q->where('libelle', TypeUserEnum::Coach->value))
                    ->count()
            )
                ->description('Coachs actifs')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info')
                ->icon('heroicon-o-user-group'),

            Stat::make(
                'Suivis en Cours',
                AccompagnementActif::where('sae_id', $saeId)
                    ->where('statut', StatutAccompagnementActifEnum::En_Cours->value)
                    ->count()
            )
                ->description('Accompagnements')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary')
                ->icon('heroicon-o-briefcase'),
        ];
    }

    protected function getColumns(): int
    {
        return 3;
    }
}
