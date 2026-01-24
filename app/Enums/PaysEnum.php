<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaysEnum: string implements HasLabel
{
    case Benin = 'Benin';
    case BurkinaFaso = 'Burkina Faso';
    case Cameroun = 'Cameroun';
    case Congo = 'Congo';
    case Gabon = 'Gabon';
    case Guinee = 'Guinee';
    case Mali = 'Mali';
    case Mauritanie = 'Mauritanie';
    case Niger = 'Niger';
    case Senegal = 'Senegal';
    case Tchad = 'Tchad';
    case Togo = 'Togo';
    case France = 'France';
    case Belgique = 'Belgique';
    case Canada = 'Canada';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return $this->value;
    }
}
