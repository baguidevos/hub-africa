<?php

namespace App\Filament\Auth;

use Filament\Pages\Auth\Login;

class CustomLogin extends Login
{
    public function getRegistrationUrl(): ?string
    {
        return route('account.type.selection');
    }
}
