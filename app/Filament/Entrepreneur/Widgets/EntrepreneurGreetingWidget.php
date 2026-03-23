<?php

namespace App\Filament\Entrepreneur\Widgets;

use Filament\Widgets\Widget;

class EntrepreneurGreetingWidget extends Widget
{
    protected string $view = 'filament.entrepreneur.widgets.entrepreneur-greeting-widget';

    protected int|string|array $columnSpan = 'full';

    /**
     * Contrôle l'accès au widget (seulement pour entrepreneurs)
     */
    public static function canView(): bool
    {
        return auth()->guard('entrepreneur')->check();
    }

    public function getViewData(): array
    {
        $entrepreneur = auth()->guard('entrepreneur')->user();

        $greeting = $this->getGreeting();

        return [
            'greeting' => $greeting,
            'nom' => $entrepreneur->nom,
            'prenom' => $entrepreneur->prenom,
            'statut_approbation' => $entrepreneur->statut_approbation,
            'requested_sae_nom' => $entrepreneur->requestedSae?->nom_sae,
        ];
    }

    protected function getGreeting(): string
    {
        $hour = now()->hour;

        if ($hour < 12) {
            return 'Bonjour';
        } elseif ($hour < 18) {
            return 'Bon après-midi';
        } else {
            return 'Bonsoir';
        }
    }
}
