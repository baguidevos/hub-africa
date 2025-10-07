<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum StatutAccompagnementActifEnum: string implements HasColor, HasIcon, HasLabel
{
    case En_Cours = 'en_cours';
    case Termine = 'termine';
    case Abandonne = 'abandonne';
    case Annule = 'annule';

    public function getValue(): string
    {
        return $this->value;
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::En_Cours => __('En cours'),
            self::Termine => __('Terminé'),
            self::Abandonne => __('Abandonné'),
            self::Annule => __('Annulé'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::En_Cours => 'zinc',
            self::Termine => 'success',
            self::Abandonne => 'warning',
            self::Annule => 'danger',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::En_Cours => Heroicon::ArrowPath,
            self::Termine => Heroicon::CheckCircle,
            self::Abandonne => Heroicon::XCircle,
            self::Annule => Heroicon::XMark,
        };
    }
}
