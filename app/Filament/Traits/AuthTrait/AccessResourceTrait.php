<?php

namespace App\Filament\Traits\AuthTrait;

use Illuminate\Support\Facades\Auth;

trait AccessResourceTrait
{
    public static function canAccess(): bool
    {
        return ! Auth::guest();
    }
}
