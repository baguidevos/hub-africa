<?php

namespace App\Filament\Entrepreneur\Widgets;

use Filament\Widgets\Widget;

class EntrepreneurSaeInfoWidget extends Widget
{
    protected string $view = 'filament.entrepreneur.widgets.entrepreneur-sae-info-widget';

    // protected int|string|array $columnSpan = [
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
        $sae = $entrepreneur->sae;

        if (! $sae) {
            return [
                'hasSae' => false,
                'message' => 'Aucun SAE associé',
            ];
        }

        return [
            'hasSae' => true,
            'sae' => $sae,
            'nom' => $sae->nom_sae,
            'logo' => $sae->logo,
            'universite' => $sae->nom_universite,
            'email' => $sae->email_sae,
        ];
    }
}
