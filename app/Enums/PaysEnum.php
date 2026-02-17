<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaysEnum: string implements HasLabel
{
    // Afrique
    case Algerie = 'Algérie';
    case Angola = 'Angola';
    case Benin = 'Bénin';
    case Botswana = 'Botswana';
    case BurkinaFaso = 'Burkina Faso';
    case Burundi = 'Burundi';
    case CapVert = 'Cap-Vert';
    case Cameroun = 'Cameroun';
    case RepubliqueCentrafricaine = 'République centrafricaine';
    case Tchad = 'Tchad';
    case Comores = 'Comores';
    case Congo = 'Congo';
    case CongoRDC = 'RD Congo';
    case CoteDivoire = 'Côte d\'Ivoire';
    case Djibouti = 'Djibouti';
    case Egypte = 'Égypte';
    case GuineeEquatoriale = 'Guinée équatoriale';
    case Erythree = 'Érythrée';
    case Eswatini = 'Eswatini';
    case Ethiopie = 'Éthiopie';
    case Gabon = 'Gabon';
    case Gambie = 'Gambie';
    case Ghana = 'Ghana';
    case Guinee = 'Guinée';
    case GuineeBissau = 'Guinée-Bissau';
    case Kenya = 'Kenya';
    case Lesotho = 'Lesotho';
    case Liberia = 'Libéria';
    case Libye = 'Libye';
    case Madagascar = 'Madagascar';
    case Malawi = 'Malawi';
    case Mali = 'Mali';
    case Mauritanie = 'Mauritanie';
    case Maurice = 'Maurice';
    case Maroc = 'Maroc';
    case Mozambique = 'Mozambique';
    case Namibie = 'Namibie';
    case Niger = 'Niger';
    case Nigeria = 'Nigéria';
    case Rwanda = 'Rwanda';
    case SaoTomeEtPrincipe = 'São Tomé-et-Principe';
    case Senegal = 'Sénégal';
    case Seychelles = 'Seychelles';
    case SierraLeone = 'Sierra Leone';
    case Somalie = 'Somalie';
    case AfriqueDuSud = 'Afrique du Sud';
    case SoudanDuSud = 'Soudan du Sud';
    case Soudan = 'Soudan';
    case Tanzanie = 'Tanzanie';
    case Togo = 'Togo';
    case Tunisie = 'Tunisie';
    case Ouganda = 'Ouganda';
    case Zambie = 'Zambie';
    case Zimbabwe = 'Zimbabwe';

    // Europe & Amérique
    case France = 'France';
    case Belgique = 'Belgique';
    case Canada = 'Canada';

    // Autre
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return $this->value;
    }
}
