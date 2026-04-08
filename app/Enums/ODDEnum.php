<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ODDEnum: int implements HasLabel
{
    case PAS_DE_PAUVRETE = 1;
    case FAIM_ZERO = 2;
    case BONNE_SANTE_ET_BIEN_ETRE = 3;
    case EDUCATION_DE_QUALITE = 4;
    case EGALITE_ENTRE_LES_SEXES = 5;
    case EAU_PROPRE_ET_ASSAINISSEMENT = 6;
    case ENERGIE_PROPRE_ET_D_UN_COUT_ABORDABLE = 7;
    case TRAVAIL_DECENT_ET_CROISSANCE_ECONOMIQUE = 8;
    case INDUSTRIE_INNOVATION_ET_INFRASTRUCTURE = 9;
    case INEGALITES_REDUITES = 10;
    case VILLES_ET_COMMUNAUTES_DURABLES = 11;
    case CONSOMMATION_ET_PRODUCTION_RESPONSABLES = 12;
    case LUTTE_CONTRE_LES_CHANGEMENTS_CLIMATIQUES = 13;
    case VIE_AQUATIQUE = 14;
    case VIE_TERRESTRE = 15;
    case PAIX_JUSTICE_ET_INSTITUTIONS_EFFICACES = 16;
    case PARTENARIATS_POUR_LA_REALISATION_DES_OBJECTIFS = 17;

    public function getLabel(): string
    {
        return match ($this) {
            self::PAS_DE_PAUVRETE => '(1) Pas de pauvreté',
            self::FAIM_ZERO => '(2) Faim zéro',
            self::BONNE_SANTE_ET_BIEN_ETRE => '(3) Bonne santé et bien-être',
            self::EDUCATION_DE_QUALITE => '(4) Éducation de qualité',
            self::EGALITE_ENTRE_LES_SEXES => '(5) Égalité entre les sexes',
            self::EAU_PROPRE_ET_ASSAINISSEMENT => '(6) Eau propre et assainissement',
            self::ENERGIE_PROPRE_ET_D_UN_COUT_ABORDABLE => '(7) Énergie propre et d’un coût abordable',
            self::TRAVAIL_DECENT_ET_CROISSANCE_ECONOMIQUE => '(8) Travail décent et croissance économique',
            self::INDUSTRIE_INNOVATION_ET_INFRASTRUCTURE => '(9) Industrie, innovation et infrastructure',
            self::INEGALITES_REDUITES => '(10) Inégalités réduites',
            self::VILLES_ET_COMMUNAUTES_DURABLES => '(11) Villes et communautés durables',
            self::CONSOMMATION_ET_PRODUCTION_RESPONSABLES => '(12) Consommation et production responsables',
            self::LUTTE_CONTRE_LES_CHANGEMENTS_CLIMATIQUES => '(13) Lutte contre les changements climatiques',
            self::VIE_AQUATIQUE => '(14) Vie aquatique',
            self::VIE_TERRESTRE => '(15) Vie terrestre',
            self::PAIX_JUSTICE_ET_INSTITUTIONS_EFFICACES => '(16) Paix, justice et institutions efficaces',
            self::PARTENARIATS_POUR_LA_REALISATION_DES_OBJECTIFS => '(17) Partenariats pour la réalisation des objectifs',
        };
    }
}
