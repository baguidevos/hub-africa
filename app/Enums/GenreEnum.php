<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum GenreEnum: string implements HasLabel, HasIcon, HasDescription, HasColor
{
    case Masculin = 'Masculin';
    case Feminin = 'Féminin';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return $this->name;
    }



    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Masculin => 'gray',
            self::Feminin => 'warning',
            self::Autre => 'info',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Masculin => Heroicon::DocumentCurrencyRupee,
            self::Feminin => 'heroicon-m-eye',
            self::Autre => 'heroicon-m-user',
        };
    }

    public function getDescription(): ?string
    {
        return match ($this) {
            self::Masculin => 'This has not finished being written yet.',
            self::Feminin => 'This is ready for a staff member to read.',
            self::Autre => 'Autre option pour le genre.',
        };
    }
}
