<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DomaineEtudeEnum: string implements HasLabel
{
    case Informatique = 'Informatique';
    case Gestion = 'Gestion';
    case Agriculture = 'Agriculture';
    case Sante = 'Santé';
    case Ingenierie = 'Ingénierie';
    case Droit = 'Droit';
    case Arts = 'Arts';
    case SciencesSociales = 'Sciences Sociales';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Informatique => 'Informatique',
            self::Gestion => 'Gestion',
            self::Agriculture => 'Agriculture',
            self::Sante => 'Santé',
            self::Ingenierie => 'Ingénierie',
            self::Droit => 'Droit',
            self::Arts => 'Arts',
            self::SciencesSociales => 'Sciences Sociales',
            self::Autre => 'Autre',
        };
    }
}
