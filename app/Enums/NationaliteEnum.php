<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NationaliteEnum: string implements HasLabel
{
    case Beninoise = 'Beninoise';
    case Burkinabe = 'Burkinabe';
    case Camerounaise = 'Camerounaise';
    case Congolaise = 'Congolaise';
    case Ivoirienne = 'Ivoirienne';
    case Gabonaise = 'Gabonaise';
    case Guineenne = 'Guineenne';
    case Malienne = 'Malienne';
    case Mauritanienne = 'Mauritanienne';
    case Nigerienne = 'Nigerienne';
    case Senegalaise = 'Senegalaise';
    case Tchadienne = 'Tchadienne';
    case Togolaise = 'Togolaise';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Beninoise => 'Béninoise',
            self::Burkinabe => 'Burkinabè',
            self::Camerounaise => 'Camerounaise',
            self::Congolaise => 'Congolaise',
            self::Ivoirienne => 'Ivoirienne',
            self::Gabonaise => 'Gabonaise',
            self::Guineenne => 'Guinéenne',
            self::Malienne => 'Malienne',
            self::Mauritanienne => 'Mauritanienne',
            self::Nigerienne => 'Nigérienne',
            self::Senegalaise => 'Sénégalaise',
            self::Tchadienne => 'Tchadienne',
            self::Togolaise => 'Togolaise',
            self::Autre => 'Autre',
        };
    }
}
