<?php

namespace App\Enums;

enum TypeUserEnum: string
{
    case Admin = 'Webmaster';
    case Responsable = 'Responsable';
    case Coach = 'Coach';
    case Entrepreneur = 'Entrepreneur';
    case Partenaire = 'Partenaire';
}
