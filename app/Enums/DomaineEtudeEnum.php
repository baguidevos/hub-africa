<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DomaineEtudeEnum: string implements HasLabel
{
    // Sciences & Technologies
    case Informatique = 'Informatique';
    case Mathematiques = 'Mathématiques';
    case Physique = 'Physique';
    case Chimie = 'Chimie';
    case Biologie = 'Biologie';
    case Ingenierie = 'Ingénierie';
    case IngenierieInformatique = 'Ingénierie informatique';
    case IngenierieElectrique = 'Ingénierie électrique';
    case IngenierieMecanique = 'Ingénierie mécanique';
    case IngenierieChimique = 'Ingénierie chimique';
    case IngenierieCivile = 'Ingénierie civile / BTP';
    case Telecommunications = 'Télécommunications';
    case Electronique = 'Électronique';
    case Automatique = 'Automatique / Robotique';
    case Aeronautique = 'Aéronautique / Aérospatial';
    case Environnement = 'Sciences de l\'environnement';
    case Geologie = 'Géologie / Géosciences';
    case Geographie = 'Géographie';
    case Agronomie = 'Agronomie';
    case Agriculture = 'Agriculture';
    case Elevage = 'Élevage / Zootechnie';
    case Foresterie = 'Foresterie';
    case Veterinaire = 'Médecine vétérinaire';
    
    // Santé
    case Sante = 'Santé';
    case Medecine = 'Médecine';
    case Pharmacie = 'Pharmacie';
    case Soins = 'Soins infirmiers';
    case Sage = 'Sage-femme / Maïeutique';
    case Kinesitherapie = 'Kinésithérapie';
    case Laboratoire = 'Analyses biomédicales';
    case Nutrition = 'Nutrition / Diététique';
    case SantePublique = 'Santé publique';
    case Dentaire = 'Médecine dentaire';
    case Optometrie = 'Optométrie';
    case Psychologie = 'Psychologie';
    
    // Sciences économiques & Gestion
    case Gestion = 'Gestion / Management';
    case Economie = 'Économie';
    case Commerce = 'Commerce / Marketing';
    case Comptabilite = 'Comptabilité / Finance';
    case RessourcesHumaines = 'Ressources humaines';
    case Entrepreneuriat = 'Entrepreneuriat';
    case Banque = 'Banque / Finance';
    case Assurance = 'Assurance';
    case Logistique = 'Logistique / Supply Chain';
    case Tourisme = 'Tourisme / Hôtellerie';
    
    // Droit & Sciences politiques
    case Droit = 'Droit';
    case DroitPrive = 'Droit privé';
    case DroitPublic = 'Droit public';
    case DroitAffaires = 'Droit des affaires';
    case SciencesPolitiques = 'Sciences politiques';
    case RelationsInternationales = 'Relations internationales';
    case Administration = 'Administration publique';
    
    // Sciences humaines & sociales
    case SciencesSociales = 'Sciences sociales';
    case Sociologie = 'Sociologie';
    case Anthropologie = 'Anthropologie';
    case Histoire = 'Histoire';
    case Philosophie = 'Philosophie';
    case Archeologie = 'Archéologie';
    case ServiceSocial = 'Service social / Travail social';
    
    // Lettres & Langues
    case Lettres = 'Lettres / Littérature';
    case Langues = 'Langues / Linguistique';
    case TraductionInterpretation = 'Traduction / Interprétation';
    case FLE = 'Français langue étrangère (FLE)';
    case Anglais = 'Études anglaises';
    
    // Arts & Communication
    case Arts = 'Arts';
    case BeauxArts = 'Beaux-arts';
    case Design = 'Design / Design graphique';
    case Architecture = 'Architecture';
    case Musique = 'Musique';
    case Theatre = 'Théâtre / Arts du spectacle';
    case Cinema = 'Cinéma / Audiovisuel';
    case Communication = 'Communication';
    case Journalisme = 'Journalisme';
    case RelationsPubliques = 'Relations publiques';
    case Mode = 'Mode / Stylisme';
    
    // Éducation
    case Education = 'Éducation / Sciences de l\'éducation';
    case Enseignement = 'Enseignement / Pédagogie';
    case EnseignementPrimaire = 'Enseignement primaire';
    case EnseignementSecondaire = 'Enseignement secondaire';
    case EducationSpecialisee = 'Éducation spécialisée';
    
    // Autres domaines
    case Theologie = 'Théologie / Sciences religieuses';
    case Sport = 'Sport / Éducation physique (STAPS)';
    case Bibliotheque = 'Bibliothéconomie / Sciences de l\'information';
    case Criminologie = 'Criminologie / Sciences forensiques';
    case Urbanisme = 'Urbanisme / Aménagement du territoire';
    case Securite = 'Sécurité / Défense';
    case Maritime = 'Sciences maritimes / Navigation';
    case Autre = 'Autre';

    public function getLabel(): ?string
    {
        return match ($this) {
            // Sciences & Technologies
            self::Informatique => 'Informatique',
            self::Mathematiques => 'Mathématiques',
            self::Physique => 'Physique',
            self::Chimie => 'Chimie',
            self::Biologie => 'Biologie',
            self::Ingenierie => 'Ingénierie',
            self::IngenierieInformatique => 'Ingénierie informatique',
            self::IngenierieElectrique => 'Ingénierie électrique',
            self::IngenierieMecanique => 'Ingénierie mécanique',
            self::IngenierieChimique => 'Ingénierie chimique',
            self::IngenierieCivile => 'Ingénierie civile / BTP',
            self::Telecommunications => 'Télécommunications',
            self::Electronique => 'Électronique',
            self::Automatique => 'Automatique / Robotique',
            self::Aeronautique => 'Aéronautique / Aérospatial',
            self::Environnement => 'Sciences de l\'environnement',
            self::Geologie => 'Géologie / Géosciences',
            self::Geographie => 'Géographie',
            self::Agronomie => 'Agronomie',
            self::Agriculture => 'Agriculture',
            self::Elevage => 'Élevage / Zootechnie',
            self::Foresterie => 'Foresterie',
            self::Veterinaire => 'Médecine vétérinaire',
            
            // Santé
            self::Sante => 'Santé',
            self::Medecine => 'Médecine',
            self::Pharmacie => 'Pharmacie',
            self::Soins => 'Soins infirmiers',
            self::Sage => 'Sage-femme / Maïeutique',
            self::Kinesitherapie => 'Kinésithérapie',
            self::Laboratoire => 'Analyses biomédicales',
            self::Nutrition => 'Nutrition / Diététique',
            self::SantePublique => 'Santé publique',
            self::Dentaire => 'Médecine dentaire',
            self::Optometrie => 'Optométrie',
            self::Psychologie => 'Psychologie',
            
            // Sciences économiques & Gestion
            self::Gestion => 'Gestion / Management',
            self::Economie => 'Économie',
            self::Commerce => 'Commerce / Marketing',
            self::Comptabilite => 'Comptabilité / Finance',
            self::RessourcesHumaines => 'Ressources humaines',
            self::Entrepreneuriat => 'Entrepreneuriat',
            self::Banque => 'Banque / Finance',
            self::Assurance => 'Assurance',
            self::Logistique => 'Logistique / Supply Chain',
            self::Tourisme => 'Tourisme / Hôtellerie',
            
            // Droit & Sciences politiques
            self::Droit => 'Droit',
            self::DroitPrive => 'Droit privé',
            self::DroitPublic => 'Droit public',
            self::DroitAffaires => 'Droit des affaires',
            self::SciencesPolitiques => 'Sciences politiques',
            self::RelationsInternationales => 'Relations internationales',
            self::Administration => 'Administration publique',
            
            // Sciences humaines & sociales
            self::SciencesSociales => 'Sciences sociales',
            self::Sociologie => 'Sociologie',
            self::Anthropologie => 'Anthropologie',
            self::Histoire => 'Histoire',
            self::Philosophie => 'Philosophie',
            self::Archeologie => 'Archéologie',
            self::ServiceSocial => 'Service social / Travail social',
            
            // Lettres & Langues
            self::Lettres => 'Lettres / Littérature',
            self::Langues => 'Langues / Linguistique',
            self::TraductionInterpretation => 'Traduction / Interprétation',
            self::FLE => 'Français langue étrangère (FLE)',
            self::Anglais => 'Études anglaises',
            
            // Arts & Communication
            self::Arts => 'Arts',
            self::BeauxArts => 'Beaux-arts',
            self::Design => 'Design / Design graphique',
            self::Architecture => 'Architecture',
            self::Musique => 'Musique',
            self::Theatre => 'Théâtre / Arts du spectacle',
            self::Cinema => 'Cinéma / Audiovisuel',
            self::Communication => 'Communication',
            self::Journalisme => 'Journalisme',
            self::RelationsPubliques => 'Relations publiques',
            self::Mode => 'Mode / Stylisme',
            
            // Éducation
            self::Education => 'Éducation / Sciences de l\'éducation',
            self::Enseignement => 'Enseignement / Pédagogie',
            self::EnseignementPrimaire => 'Enseignement primaire',
            self::EnseignementSecondaire => 'Enseignement secondaire',
            self::EducationSpecialisee => 'Éducation spécialisée',
            
            // Autres domaines
            self::Theologie => 'Théologie / Sciences religieuses',
            self::Sport => 'Sport / Éducation physique (STAPS)',
            self::Bibliotheque => 'Bibliothéconomie / Sciences de l\'information',
            self::Criminologie => 'Criminologie / Sciences forensiques',
            self::Urbanisme => 'Urbanisme / Aménagement du territoire',
            self::Securite => 'Sécurité / Défense',
            self::Maritime => 'Sciences maritimes / Navigation',
            self::Autre => 'Autre',
        };
    }
}
