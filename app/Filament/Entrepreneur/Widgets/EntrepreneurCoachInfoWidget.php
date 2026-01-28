<?php

namespace App\Filament\Entrepreneur\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

class EntrepreneurCoachInfoWidget extends Widget
{
    protected string $view = 'filament.entrepreneur.widgets.entrepreneur-coach-info-widget';

    //  protected int | string | array $columnSpan = [
    //     'md' => 6,
    //     'xl' => 6,
    //     'lg' => 2,
    // ];

    public static function canView(): bool
    {
        return auth()->guard('entrepreneur')->check();
    }

    public function getViewData(): array
    {
        $entrepreneur = auth()->guard('entrepreneur')->user();

        // Récupérer le coach via les projets
        $coach = User::whereHas('projets', function($query) use ($entrepreneur) {
            $query->where('projets.id', $entrepreneur->projet?->id);
        })->first();

        if (!$coach) {
            return [
                'hasCoach' => false,
                'message' => 'Aucun coach assigné pour le moment',
            ];
        }

        $nbProjetsCoach = $coach->projets()->count();

        return [
            'hasCoach' => true,
            'coach' => $coach,
            'nomComplet' => trim($coach->name . ' ' . $coach->prenom),
            'email' => $coach->email,
            'telephone' => $coach->telephone,
            'nbProjets' => $nbProjetsCoach,
        ];
    }
}
