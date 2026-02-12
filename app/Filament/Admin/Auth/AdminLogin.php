<?php

namespace App\Filament\Admin\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class AdminLogin extends Login
{
    protected static ?string $title = 'Connexion Administrateur';

    protected string $view = 'filament.admin.auth.login';

    public function getHeading(): string|Htmlable
    {
        return "Espace d'Administration";
    }

    public function getSubheading(): string|Htmlable|null
    {
        return "Gérez l'écosystème Hub-Africa avec efficacité.";
    }


    public function formActions()
    {
        return $this->getAuthenticateFormAction()->withAttributes([
            'class' => 'w-full',
        ]);
    }
}
