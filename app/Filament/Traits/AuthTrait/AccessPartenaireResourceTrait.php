<?php

namespace App\Filament\Traits\AuthTrait;

use Illuminate\Support\Facades\Auth;

trait AccessPartenaireResourceTrait
{
    public static function canAccess(): bool
    {
        return ! Auth::guard('partenaire')->guest();
    }
}
