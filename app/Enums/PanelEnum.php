<?php

namespace App\Enums;

enum PanelEnum: string
{
    case SAE = 'saes';
    case COACH = 'coachs';
    case ENTREPRENEUR = 'entrepreneur';
    case ADMIN = 'admin';
    case PARTENAIRE = 'partenaire';
}
