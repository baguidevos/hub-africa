<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum AdminEnum : string implements HasLabel, HasIcon, HasDescription, HasColor
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SuperAdmin => 'Super_Admin',
            self::Admin => 'Admin',
        };
    }



      public function getColor(): string | array | null
    {
        return match ($this) {
            self::SuperAdmin => 'gray',
            self::Admin => 'warning',
        };
    }

     public function getIcon(): \BackedEnum|null|string
    {
        return match ($this) {
            self::SuperAdmin => Heroicon::UserCircle,
            self::Admin => Heroicon::User,
        };
    }

      public function getDescription(): ?string
    {
        return match ($this) {
            self::SuperAdmin => 'Le régent du site',
            self::Admin => 'A quelques droit du super admin.',
        };
    }
}
