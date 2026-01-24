<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum IndicatifEnum: string implements HasLabel
{
    case Togo = '+228';
    case Benin = '+229';
    case BurkinaFaso = '+226';
    case Cameroun = '+237';
    case Congo = '+242';
    case Gabon = '+241';
    case Guinee = '+224';
    case Mali = '+223';
    case Mauritanie = '+222';
    case Niger = '+227';
    case Senegal = '+221';
    case Tchad = '+235';
    case France = '+33';
    case Belgique = '+32';
    case Canada = '+1';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Togo => '+228 (Togo)',
            self::Benin => '+229 (Bénin)',
            self::BurkinaFaso => '+226 (Burkina Faso)',
            self::Cameroun => '+237 (Cameroun)',
            self::Congo => '+242 (Congo)',
            self::Gabon => '+241 (Gabon)',
            self::Guinee => '+224 (Guinée)',
            self::Mali => '+223 (Mali)',
            self::Mauritanie => '+222 (Mauritanie)',
            self::Niger => '+227 (Niger)',
            self::Senegal => '+221 (Sénégal)',
            self::Tchad => '+235 (Tchad)',
            self::France => '+33 (France)',
            self::Belgique => '+32 (Belgique)',
            self::Canada => '+1 (Canada)',
        };
    }
}
