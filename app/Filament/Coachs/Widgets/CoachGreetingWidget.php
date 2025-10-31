<?php

namespace App\Filament\Coachs\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class CoachGreetingWidget extends Widget
{
    protected string $view = 'filament.coachs.widgets.coach-greeting-widget';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = Auth::user();
        return $user && $user->isCoach();
    }

    public function getViewData(): array
    {
        $coach = Auth::user();

        $greeting = $this->getGreeting();

        return [
            'greeting' => $greeting,
            'nom' => $coach->name,
            'prenom' => $coach->prenom,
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
