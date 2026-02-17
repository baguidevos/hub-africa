<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum IndicatifEnum: string implements HasLabel
{
    // Afrique
    case Algerie = '+213';
    case Angola = '+244';
    case Benin = '+229';
    case Botswana = '+267';
    case BurkinaFaso = '+226';
    case Burundi = '+257';
    case CapVert = '+238';
    case Cameroun = '+237';
    case RepubliqueCentrafricaine = '+236';
    case Tchad = '+235';
    case Comores = '+269';
    case Congo = '+242';
    case CongoRDC = '+243';
    case CoteDivoire = '+225';
    case Djibouti = '+253';
    case Egypte = '+20';
    case GuineeEquatoriale = '+240';
    case Erythree = '+291';
    case Eswatini = '+268';
    case Ethiopie = '+251';
    case Gabon = '+241';
    case Gambie = '+220';
    case Ghana = '+233';
    case Guinee = '+224';
    case GuineeBissau = '+245';
    case Kenya = '+254';
    case Lesotho = '+266';
    case Liberia = '+231';
    case Libye = '+218';
    case Madagascar = '+261';
    case Malawi = '+265';
    case Mali = '+223';
    case Mauritanie = '+222';
    case Maurice = '+230';
    case Maroc = '+212';
    case Mozambique = '+258';
    case Namibie = '+264';
    case Niger = '+227';
    case Nigeria = '+234';
    case Rwanda = '+250';
    case SaoTomeEtPrincipe = '+239';
    case Senegal = '+221';
    case Seychelles = '+248';
    case SierraLeone = '+232';
    case Somalie = '+252';
    case AfriqueDuSud = '+27';
    case SoudanDuSud = '+211';
    case Soudan = '+249';
    case Tanzanie = '+255';
    case Togo = '+228';
    case Tunisie = '+216';
    case Ouganda = '+256';
    case Zambie = '+260';
    case Zimbabwe = '+263';

    // Europe & Amérique
    case France = '+33';
    case Belgique = '+32';
    case Canada = '+1';

    public function getLabel(): ?string
    {
        return match ($this) {
            // Afrique
            self::Algerie => '+213 (Algérie)',
            self::Angola => '+244 (Angola)',
            self::Benin => '+229 (Bénin)',
            self::Botswana => '+267 (Botswana)',
            self::BurkinaFaso => '+226 (Burkina Faso)',
            self::Burundi => '+257 (Burundi)',
            self::CapVert => '+238 (Cap-Vert)',
            self::Cameroun => '+237 (Cameroun)',
            self::RepubliqueCentrafricaine => '+236 (République centrafricaine)',
            self::Tchad => '+235 (Tchad)',
            self::Comores => '+269 (Comores)',
            self::Congo => '+242 (Congo)',
            self::CongoRDC => '+243 (RD Congo)',
            self::CoteDivoire => '+225 (Côte d\'Ivoire)',
            self::Djibouti => '+253 (Djibouti)',
            self::Egypte => '+20 (Égypte)',
            self::GuineeEquatoriale => '+240 (Guinée équatoriale)',
            self::Erythree => '+291 (Érythrée)',
            self::Eswatini => '+268 (Eswatini)',
            self::Ethiopie => '+251 (Éthiopie)',
            self::Gabon => '+241 (Gabon)',
            self::Gambie => '+220 (Gambie)',
            self::Ghana => '+233 (Ghana)',
            self::Guinee => '+224 (Guinée)',
            self::GuineeBissau => '+245 (Guinée-Bissau)',
            self::Kenya => '+254 (Kenya)',
            self::Lesotho => '+266 (Lesotho)',
            self::Liberia => '+231 (Libéria)',
            self::Libye => '+218 (Libye)',
            self::Madagascar => '+261 (Madagascar)',
            self::Malawi => '+265 (Malawi)',
            self::Mali => '+223 (Mali)',
            self::Mauritanie => '+222 (Mauritanie)',
            self::Maurice => '+230 (Maurice)',
            self::Maroc => '+212 (Maroc)',
            self::Mozambique => '+258 (Mozambique)',
            self::Namibie => '+264 (Namibie)',
            self::Niger => '+227 (Niger)',
            self::Nigeria => '+234 (Nigéria)',
            self::Rwanda => '+250 (Rwanda)',
            self::SaoTomeEtPrincipe => '+239 (São Tomé-et-Principe)',
            self::Senegal => '+221 (Sénégal)',
            self::Seychelles => '+248 (Seychelles)',
            self::SierraLeone => '+232 (Sierra Leone)',
            self::Somalie => '+252 (Somalie)',
            self::AfriqueDuSud => '+27 (Afrique du Sud)',
            self::SoudanDuSud => '+211 (Soudan du Sud)',
            self::Soudan => '+249 (Soudan)',
            self::Tanzanie => '+255 (Tanzanie)',
            self::Togo => '+228 (Togo)',
            self::Tunisie => '+216 (Tunisie)',
            self::Ouganda => '+256 (Ouganda)',
            self::Zambie => '+260 (Zambie)',
            self::Zimbabwe => '+263 (Zimbabwe)',

            // Europe & Amérique
            self::France => '+33 (France)',
            self::Belgique => '+32 (Belgique)',
            self::Canada => '+1 (Canada)',
        };
    }
}
