<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum NavigationGroup: string implements HasColor, HasIcon, HasLabel
{
    case Entrepreneur = 'Entrepreneurs';
    case Saes = 'Saes';
    case Paramètres = 'Paramètres';
    //    case Business

    public function getLabel(): string
    {
        return match ($this) {
            self::Entrepreneur => 'Entrepreneur',
            self::Saes => 'Saes',
            self::Paramètres => 'Paramètres',
            //            self::Business => 'Business',
        };
    }

    public function getIcon(): string|\BackedEnum|null
    {
        return match ($this) {
            self::Entrepreneur => Heroicon::OutlinedUser,
            self::Saes => Heroicon::BuildingOffice,
            self::Paramètres => Heroicon::Cog8Tooth,
            //            self::Business => 'lucide-briefcase-business',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Entrepreneur => 'gray',
            self::Saes => 'danger',
            self::Paramètres => 'info',
            //            self::Business => 'success',
        };
    }
}
