<?php

namespace App\Enums;

enum EvenementStatusEnum: string
{
    case BROUILLON = 'brouillon';
    case PUBLIE = 'publie';
    case TERMINE = 'termine';
    case ANNULE = 'annule';
}
