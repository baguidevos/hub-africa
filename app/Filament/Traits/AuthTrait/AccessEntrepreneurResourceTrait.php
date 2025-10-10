<?php
namespace App\Filament\Traits\AuthTrait;

use Illuminate\Support\Facades\Auth;

trait AccessEntrepreneurResourceTrait {

    public static function canAccess(): bool
    {
        return !Auth::guard('entrepreneur')->guest();
    }
}
