<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NationaliteEnum: string implements HasLabel
{
    // Afrique
    case Algerienne = 'Algerienne';
    case Angolaise = 'Angolaise';
    case Beninoise = 'Beninoise';
    case Botswanaise = 'Botswanaise';
    case Burkinabe = 'Burkinabe';
    case Burundaise = 'Burundaise';
    case Capverdienne = 'Capverdienne';
    case Camerounaise = 'Camerounaise';
    case Centrafricaine = 'Centrafricaine';
    case Tchadienne = 'Tchadienne';
    case Comorienne = 'Comorienne';
    case Congolaise = 'Congolaise';
    case CongolaisRDC = 'CongolaisRDC';
    case Ivoirienne = 'Ivoirienne';
    case Djiboutienne = 'Djiboutienne';
    case Egyptienne = 'Egyptienne';
    case Equatoguineenne = 'Equatoguineenne';
    case Erythreenne = 'Erythreenne';
    case Swazi = 'Swazi';
    case Ethiopienne = 'Ethiopienne';
    case Gabonaise = 'Gabonaise';
    case Gambienne = 'Gambienne';
    case Ghaneenne = 'Ghaneenne';
    case Guineenne = 'Guineenne';
    case Bissaoguineenne = 'Bissaoguineenne';
    case Kenyane = 'Kenyane';
    case Lesothane = 'Lesothane';
    case Liberienne = 'Liberienne';
    case Libyenne = 'Libyenne';
    case Malgache = 'Malgache';
    case Malawite = 'Malawite';
    case Malienne = 'Malienne';
    case Mauritanienne = 'Mauritanienne';
    case Mauricienne = 'Mauricienne';
    case Marocaine = 'Marocaine';
    case Mozambicaine = 'Mozambicaine';
    case Namibienne = 'Namibienne';
    case Nigerienne = 'Nigerienne';
    case Nigeriane = 'Nigeriane';
    case Rwandaise = 'Rwandaise';
    case Santomeenne = 'Santomeenne';
    case Senegalaise = 'Senegalaise';
    case Seychelloise = 'Seychelloise';
    case Sierraleonaise = 'Sierraleonaise';
    case Somalienne = 'Somalienne';
    case SudAfricaine = 'SudAfricaine';
    case SudSoudanaise = 'SudSoudanaise';
    case Soudanaise = 'Soudanaise';
    case Tanzanienne = 'Tanzanienne';
    case Togolaise = 'Togolaise';
    case Tunisienne = 'Tunisienne';
    case Ougandaise = 'Ougandaise';
    case Zambienne = 'Zambienne';
    case Zimbabweenne = 'Zimbabweenne';

    // Europe & Amérique
    case Francaise = 'Francaise';
    case Belge = 'Belge';
    case Canadienne = 'Canadienne';

    // Autre
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            // Afrique
            self::Algerienne => 'Algérienne',
            self::Angolaise => 'Angolaise',
            self::Beninoise => 'Béninoise',
            self::Botswanaise => 'Botswanaise',
            self::Burkinabe => 'Burkinabè',
            self::Burundaise => 'Burundaise',
            self::Capverdienne => 'Cap-verdienne',
            self::Camerounaise => 'Camerounaise',
            self::Centrafricaine => 'Centrafricaine',
            self::Tchadienne => 'Tchadienne',
            self::Comorienne => 'Comorienne',
            self::Congolaise => 'Congolaise',
            self::CongolaisRDC => 'Congolaise (RDC)',
            self::Ivoirienne => 'Ivoirienne',
            self::Djiboutienne => 'Djiboutienne',
            self::Egyptienne => 'Égyptienne',
            self::Equatoguineenne => 'Équato-guinéenne',
            self::Erythreenne => 'Érythréenne',
            self::Swazi => 'Swazi',
            self::Ethiopienne => 'Éthiopienne',
            self::Gabonaise => 'Gabonaise',
            self::Gambienne => 'Gambienne',
            self::Ghaneenne => 'Ghanéenne',
            self::Guineenne => 'Guinéenne',
            self::Bissaoguineenne => 'Bissao-guinéenne',
            self::Kenyane => 'Kényane',
            self::Lesothane => 'Lesothane',
            self::Liberienne => 'Libérienne',
            self::Libyenne => 'Libyenne',
            self::Malgache => 'Malgache',
            self::Malawite => 'Malawite',
            self::Malienne => 'Malienne',
            self::Mauritanienne => 'Mauritanienne',
            self::Mauricienne => 'Mauricienne',
            self::Marocaine => 'Marocaine',
            self::Mozambicaine => 'Mozambicaine',
            self::Namibienne => 'Namibienne',
            self::Nigerienne => 'Nigérienne',
            self::Nigeriane => 'Nigériane',
            self::Rwandaise => 'Rwandaise',
            self::Santomeenne => 'Santoméenne',
            self::Senegalaise => 'Sénégalaise',
            self::Seychelloise => 'Seychelloise',
            self::Sierraleonaise => 'Sierra-léonaise',
            self::Somalienne => 'Somalienne',
            self::SudAfricaine => 'Sud-africaine',
            self::SudSoudanaise => 'Sud-soudanaise',
            self::Soudanaise => 'Soudanaise',
            self::Tanzanienne => 'Tanzanienne',
            self::Togolaise => 'Togolaise',
            self::Tunisienne => 'Tunisienne',
            self::Ougandaise => 'Ougandaise',
            self::Zambienne => 'Zambienne',
            self::Zimbabweenne => 'Zimbabwéenne',

            // Europe & Amérique
            self::Francaise => 'Française',
            self::Belge => 'Belge',
            self::Canadienne => 'Canadienne',

            // Autre
            self::Autre => 'Autre',
        };
    }
}
