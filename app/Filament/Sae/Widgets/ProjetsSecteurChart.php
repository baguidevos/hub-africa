<?php

namespace App\Filament\Sae\Widgets;

use App\Models\Projet;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class ProjetsSecteurChart extends ChartWidget
{
    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Répartition des Projets par Secteur';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 2;

    public function getHeading(): string | Htmlable | null
    {
        return new HtmlString('
            <div class="flex items-center justify-between w-full">
                <span>' . e($this->heading) . '</span>
                <button type="button" wire:click="refreshChart" wire:loading.attr="disabled" class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium text-gray-600 hover:text-gray-950 dark:text-gray-400 dark:hover:text-white rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition" title="Actualiser le graphique">
                    <svg wire:loading.remove wire:target="refreshChart" class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <svg wire:loading wire:target="refreshChart" class="w-3.5 h-3.5 animate-spin text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Actualiser</span>
                </button>
            </div>
        ');
    }

    public function refreshChart(): void
    {
        $this->cachedData = null;
        $this->dataChecksum = null;
        $this->updateChartData();
    }
    // protected int | string | array $columnSpan = [
    //     'md' => 6,
    //     'xl' => 4,
    // ];

    protected function getData(): array
    {
        // Grouper les projets par secteur d'activité
        $projets = Projet::whereHas('entrepreneur', fn ($q) => $q->where('sae_id', Auth::user()->sae_id))
            ->selectRaw('domaine_projet, COUNT(*) as count')
            ->groupBy('domaine_projet')
            ->pluck('count', 'domaine_projet')
            ->toArray();

        $colors = [
            '#3B82F6',
            '#EF4444',
            '#10B981',
            '#F59E0B',
            '#8B5CF6',
            '#EC4899',
            '#06B6D4',
            '#84CC16',
        ];

        return [
            'datasets' => [
                [
                    'data' => array_values($projets),
                    'backgroundColor' => array_slice($colors, 0, count($projets)),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => array_keys($projets),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
