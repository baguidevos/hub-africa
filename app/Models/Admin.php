<?php

namespace App\Models;

use App\Enums\AdminEnum;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable implements FilamentUser, HasName, CanResetPassword
{
    use HasFactory, Notifiable;

    protected $guarded = [];


    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'saes') {
            return false;
        }

        if ($panel->getId() === 'admin') {
            return true;
        }

        if ($panel->getId() === 'coachs') {
            return false;
        }
        if ($panel->getId() === 'partanaire') {
            return false;
        }
        if ($panel->getId() === 'entrepreneur') {
            return false;
        }

        return false;
    }

    protected function casts(): array
    {
        return [
            'role' => AdminEnum::class,
            'indicatif' => \App\Enums\IndicatifEnum::class,
        ];
    }

    public function getFilamentName(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
