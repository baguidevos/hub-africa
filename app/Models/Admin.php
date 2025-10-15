<?php

namespace App\Models;

use App\Enums\AdminEnum;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Admin extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory;

    protected $guarded = [];


    public function canAccessPanel(Panel $panel): bool{

        return true;
    }


    protected function casts(): array
    {
        return [
            'role' => AdminEnum::class
        ];
    }

    public function getFilamentName(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
