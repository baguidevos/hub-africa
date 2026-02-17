<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DomaineProjetEnum: string implements HasLabel
{
    case Agriculture = 'Agriculture / Agro-industrie';
    case Technologie = 'Technologie / Numérique';
    case Sante = 'Santé';
    case Education = 'Éducation';
    case Environnement = 'Environnement / Énergie verte';
    case Commerce = 'Commerce / E-commerce';
    case Artisanat = 'Artisanat';
    case Services = 'Services';
    case Finance = 'Finance / Fintech';
    case Industrie = 'Industrie / Manufacturier';
    case Transport = 'Transport / Logistique';
    case Tourisme = 'Tourisme / Hôtellerie';
    case Immobilier = 'Immobilier / Construction';
    case Alimentation = 'Alimentation / Restauration';
    case Mode = 'Mode / Textile';
    case Media = 'Média / Communication';
    case Culture = 'Culture / Arts / Divertissement';
    case Sport = 'Sport / Fitness';
    case Beaute = 'Beauté / Cosmétique';
    case Conseil = 'Conseil / Consulting';
    case Formation = 'Formation professionnelle';
    case Recherche = 'Recherche / Innovation';
    case ONG = 'ONG / Action sociale';
    case Juridique = 'Juridique / Droit';
    case Securite = 'Sécurité';
    case Telecom = 'Télécommunication';
    case Eau = 'Eau / Assainissement';
    case Dechets = 'Gestion des déchets / Recyclage';
    case Minier = 'Mines / Ressources naturelles';
    case Peche = 'Pêche / Aquaculture';
    case Elevage = 'Élevage';
    case Foresterie = 'Foresterie';
    case Pharmaceutique = 'Pharmaceutique';
    case Biotechnologie = 'Biotechnologie';
    case Automobile = 'Automobile';
    case Aeronautique = 'Aéronautique';
    case Maritime = 'Maritime / Naval';
    case Energie = 'Énergie (pétrole, gaz, électricité)';
    case Assurance = 'Assurance';
    case Banque = 'Banque';
    case Comptabilite = 'Comptabilité / Audit';
    case MarketingPub = 'Marketing / Publicité';
    case RH = 'Ressources humaines';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Agriculture => 'Agriculture / Agro-industrie',
            self::Technologie => 'Technologie / Numérique',
            self::Sante => 'Santé',
            self::Education => 'Éducation',
            self::Environnement => 'Environnement / Énergie verte',
            self::Commerce => 'Commerce / E-commerce',
            self::Artisanat => 'Artisanat',
            self::Services => 'Services',
            self::Finance => 'Finance / Fintech',
            self::Industrie => 'Industrie / Manufacturier',
            self::Transport => 'Transport / Logistique',
            self::Tourisme => 'Tourisme / Hôtellerie',
            self::Immobilier => 'Immobilier / Construction',
            self::Alimentation => 'Alimentation / Restauration',
            self::Mode => 'Mode / Textile',
            self::Media => 'Média / Communication',
            self::Culture => 'Culture / Arts / Divertissement',
            self::Sport => 'Sport / Fitness',
            self::Beaute => 'Beauté / Cosmétique',
            self::Conseil => 'Conseil / Consulting',
            self::Formation => 'Formation professionnelle',
            self::Recherche => 'Recherche / Innovation',
            self::ONG => 'ONG / Action sociale',
            self::Juridique => 'Juridique / Droit',
            self::Securite => 'Sécurité',
            self::Telecom => 'Télécommunication',
            self::Eau => 'Eau / Assainissement',
            self::Dechets => 'Gestion des déchets / Recyclage',
            self::Minier => 'Mines / Ressources naturelles',
            self::Peche => 'Pêche / Aquaculture',
            self::Elevage => 'Élevage',
            self::Foresterie => 'Foresterie',
            self::Pharmaceutique => 'Pharmaceutique',
            self::Biotechnologie => 'Biotechnologie',
            self::Automobile => 'Automobile',
            self::Aeronautique => 'Aéronautique',
            self::Maritime => 'Maritime / Naval',
            self::Energie => 'Énergie (pétrole, gaz, électricité)',
            self::Assurance => 'Assurance',
            self::Banque => 'Banque',
            self::Comptabilite => 'Comptabilité / Audit',
            self::MarketingPub => 'Marketing / Publicité',
            self::RH => 'Ressources humaines',
            self::Autre => 'Autre',
        };
    }
}
