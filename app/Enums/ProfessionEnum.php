<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProfessionEnum: string implements HasLabel
{
    case Etudiant = 'Etudiant';
    case Entrepreneur = 'Entrepreneur';
    case Enseignant = 'Enseignant';
    case Chercheur = 'Chercheur';
    case Consultant = 'Consultant';
    case Employe = 'Employe';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Etudiant => 'Étudiant',
            self::Entrepreneur => 'Entrepreneur',
            self::Enseignant => 'Enseignant',
            self::Chercheur => 'Chercheur',
            self::Consultant => 'Consultant',
            self::Employe => 'Employé',
            self::Autre => 'Autre',
        };
    }
}
