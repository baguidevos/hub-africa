<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum StatutProfessionnelEnum: string implements HasLabel
{
    case Etudiant = 'Etudiant';
    case SansEmploi = 'Sans emploi';
    case Salarie = 'Salarié';
    case Entrepreneur = 'Entrepreneur';
    case Freelance = 'Freelance';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Etudiant => 'Étudiant',
            self::SansEmploi => 'Sans emploi',
            self::Salarie => 'Salarié',
            self::Entrepreneur => 'Entrepreneur',
            self::Freelance => 'Freelance',
            self::Autre => 'Autre',
        };
    }
}
