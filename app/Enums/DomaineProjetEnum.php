<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DomaineProjetEnum: string implements HasLabel
{
    case Agriculture = 'Agriculture / Agro-industrie';
    case Technologie = 'Technologie / Numérique';
    case Sante = 'Santé';
    case Education = 'Éducation';
    case Environnement = 'Environnement / Énergie verte';
    case Commerce = 'Commerce / E-commerce';
    case Artisanat = 'Artisanat';
    case Services = 'Services';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Agriculture => 'Agriculture / Agro-industrie',
            self::Technologie => 'Technologie / Numérique',
            self::Sante => 'Santé',
            self::Education => 'Éducation',
            self::Environnement => 'Environnement / Énergie verte',
            self::Commerce => 'Commerce / E-commerce',
            self::Artisanat => 'Artisanat',
            self::Services => 'Services',
            self::Autre => 'Autre',
        };
    }
}
