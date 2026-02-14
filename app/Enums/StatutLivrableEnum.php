<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatutLivrableEnum: string implements HasLabel, HasColor
{
    case EnAttente = 'en_attente';
    case Valide = 'valide';
    case Rejete = 'rejete';
    case AAmeliorer = 'a_ameliorer';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::EnAttente => 'En attente',
            self::Valide => 'Validé',
            self::Rejete => 'Rejeté',
            self::AAmeliorer => 'À améliorer',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::EnAttente => 'warning',
            self::Valide => 'success',
            self::Rejete => 'danger',
            self::AAmeliorer => 'info',
        };
    }
}
