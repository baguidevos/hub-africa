<?php

namespace App\Filament\Traits\AuthTrait;

use Illuminate\Support\Facades\Auth;

trait AccessEntrepreneurResourceTrait
{
    public static function canAccess(): bool
    {
        $user = Auth::guard('entrepreneur')->user();

        if (! $user) {
            return false;
        }

        // Le dashboard reste accessible pour voir le statut
        if (static::class === \App\Filament\Entrepreneur\Pages\EntrepreneurDashboard::class) {
            return true;
        }

        return (bool) $user->statut_approbation;
    }
}
