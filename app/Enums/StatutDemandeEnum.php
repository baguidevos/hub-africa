<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum StatutDemandeEnum: string implements HasLabel, HasColor, HasIcon
{
    case En_Attente = 'en_attente';
    case Accepte = 'acceptee';
    case Refuse = 'refusee';

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::En_Attente => __('En attente'),
            self::Accepte => __('Acceptée'),
            self::Refuse => __('Refusée'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::En_Attente => "warning",
            self::Accepte => "success",
            self::Refuse => "danger",
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::En_Attente => Heroicon::ArrowPath,
            self::Accepte => Heroicon::CheckCircle,
            self::Refuse => Heroicon::XCircle,
        };
    }



    public function badgeClass(): string
    {
        return match ($this) {
            self::Accepte => 'status-badge--accepted',
            self::Refuse => 'status-badge--refused',
            default => 'status-badge--pending',
        };
    }
}
