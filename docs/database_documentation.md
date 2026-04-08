# 📚 Documentation de la Base de Données

**Projet :** HUB-AFRICA (Iybaseed)  
**Version :** 2.0  
**Dernière mise à jour :** 30 Mars 2026  
**SGBD :** MySQL / SQLite  
**ORM :** Eloquent (Laravel 12)

---

## 📋 Table des Matières

1. [Vue d'ensemble](#vue-densemble)
2. [Diagrammes ERD](#diagrammes-erd)
3. [Module 1 : Utilisateurs & Authentification](#module-1--utilisateurs--authentification)
4. [Module 2 : SAE (Structures)](#module-2--sae-structures)
5. [Module 3 : Entrepreneurs](#module-3--entrepreneurs)
6. [Module 4 : Projets](#module-4--projets)
7. [Module 5 : Accompagnement](#module-5--accompagnement)
8. [Module 6 : Livrables & Évaluation](#module-6--livrables--évaluation)
9. [Module 7 : Formulaires Dynamiques](#module-7--formulaires-dynamiques)
10. [Module 8 : Événements](#module-8--événements)
11. [Module 9 : Formation (Cours)](#module-9--formation-cours)
12. [Module 10 : Blog & Contenu](#module-10--blog--contenu)
13. [Module 11 : Coaching Secondaire](#module-11--coaching-secondaire)
14. [Module 12 : Référentiels](#module-12--référentiels)
15. [Tables Système](#tables-système)
16. [Flux de Données](#flux-de-données)
17. [Règles Métier](#règles-métier)
18. [Sécurité et Permissions](#sécurité-et-permissions)
19. [Contraintes et Validations](#contraintes-et-validations)
20. [Performance et Index](#performance-et-index)
21. [Requêtes SQL Courantes](#requêtes-sql-courantes)
22. [Exemples de Données](#exemples-de-données)
23. [Intégrations et API](#intégrations-et-api)
24. [Maintenance](#maintenance)
25. [Références Codebase](#références-codebase)
26. [Historique des Migrations](#historique-des-migrations)
27. [Glossaire](#glossaire)
28. [Changelog](#changelog)

---

## Vue d'ensemble

### Statistiques de la Base de Données

| Métrique | Valeur |
|----------|--------|
| **Modules fonctionnels** | 12 |
| **Tables métier** | 34 |
| **Tables de liaison** | 7 |
| **Tables système** | 5 |
| **Total tables** | 46 |
| **Factories** | 31 |
| **Seeders** | 9 |
| **Policies** | 2 |

### Architecture Multi-Panel

La base de données supporte 5 panels d'administration distincts :

| Panel | Utilisateurs | Accès | Table principale |
|-------|-------------|-------|------------------|
| **Admin** | `admins` | Administration globale | `admins` |
| **SAE** | `users` (Responsables) | Gestion des structures | `saes` |
| **Coach** | `users` (Coachs) | Suivi des projets | `users` |
| **Entrepreneur** | `entrepreneurs` | Gestion de projet | `entrepreneurs` |
| **Partenaire** | `partenaires` | Monitoring (lecture) | `partenaires` |

### Flux Principal de la Plateforme

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│ Inscription  │ ──► │   Demande    │ ──► │ Approbation  │
│ Entrepreneur │     │ d'accomp.    │     │     SAE      │
└──────────────┘     └──────────────┘     └──────────────┘
                                                  │
                                                  ▼
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│   Clôture    │ ◄── │  Évaluation  │ ◄── │ Accompagnement│
│  Accompagn.  │     │   Livrables  │     │    + Coach   │
└──────────────┘     └──────────────┘     └──────────────┘
```

---

## Diagrammes ERD

### Diagramme Global des Relations

```mermaid
erDiagram
    TYPE_USERS ||--o{ USERS : "catégorise"
    TYPE_USERS ||--o{ ADMINS : "catégorise"
    
    SAE ||--o{ USERS : "emploie"
    SAE ||--o{ ENTREPRENEURS : "accueille"
    SAE ||--o{ PROJETS : "accompagne"
    SAE ||--o{ PROGRAMME_ACCOMPAGNEMENTS : "crée"
    SAE ||--o{ FORMS : "génère"
    SAE ||--o{ EVENEMENTS : "organise"
    SAE ||--o{ COURS : "publie"
    SAE ||--o{ POSTS : "publie"
    SAE ||--o{ DOCUMENTS_SAES : "stocke"
    
    ENTREPRENEUR ||--o| PROJETS : "possède"
    ENTREPRENEUR ||--o{ DEMANDE_ACCOMPAGNEMENTS : "soumet"
    ENTREPRENEUR ||--o{ ACCOMPAGNEMENT_ACTIFS : "bénéficie"
    ENTREPRENEUR ||--o{ FORM_RESPONSES : "remplit"
    
    PROJETS ||--o{ LIVRABLE_PROJETS : "soumet"
    PROJETS }|--|{ USERS : "encadré_par"
    
    PROGRAMME_ACCOMPAGNEMENTS ||--o{ DEMANDE_ACCOMPAGNEMENTS : "reçoit"
    PROGRAMME_ACCOMPAGNEMENTS }|--|{ PROJETS : "couvre"
    
    DEMANDE_ACCOMPAGNEMENTS ||--o| NOTATIONS : "évalué"
    DEMANDE_ACCOMPAGNEMENTS ||--o| FORM_RESPONSES : "lié"
    
    FORMS ||--o{ FORM_RESPONSES : "collecte"
    
    EVENEMENTS ||--o{ ACTIVITES : "contient"
    EVENEMENTS ||--o{ PARTICIPANTS : "accueille"
    
    COURS ||--o{ RESSOURCE_COURS : "inclut"
    
    POST_CATEGORIES ||--o{ POSTS : "contient"
    POSTS }|--|{ TAGS : "étiqueté"
    
    TYPE_SAES }|--|{ SAE : "catégorise"
    TYPE_DOCUMENT_SAES ||--o{ DOCUMENTS_SAES : "catégorise"
    TYPE_LIVRABLE_ENTREPRENEURS ||--o{ LIVRABLE_PROJETS : "définit"
```

### Module Utilisateurs

```mermaid
erDiagram
    TYPE_USERS {
        bigint id PK
        varchar libelle
        longtext description
    }
    
    USERS {
        bigint id PK
        bigint type_user_id FK
        bigint sae_id FK
        varchar name
        varchar prenom
        varchar email
        varchar telephone
        boolean is_active
        boolean statut_approbation
    }
    
    ADMINS {
        bigint id PK
        varchar nom
        varchar prenom
        varchar email
        varchar role
        boolean is_active
    }
    
    PARTENAIRES {
        bigint id PK
        varchar nom
        varchar prenom
        varchar email
        varchar type_partenaire
        boolean is_active
        boolean is_verified
    }
    
    TYPE_USERS ||--o{ USERS : "catégorise"
    TYPE_USERS ||--o{ ADMINS : "catégorise"
```

### Module Accompagnement

```mermaid
erDiagram
    ENTREPRENEURS {
        bigint id PK
        varchar nom
        varchar prenom
        varchar email
        bigint sae_id FK
        bigint requested_sae_id FK
        boolean statut_approbation
    }
    
    PROGRAMME_ACCOMPAGNEMENTS {
        bigint id PK
        bigint sae_id FK
        bigint form_id FK
        varchar nom_du_programme
        date date_debut
        date date_fin
        boolean etat_de_fermeture
    }
    
    DEMANDE_ACCOMPAGNEMENTS {
        bigint id PK
        bigint sae_id FK
        bigint entrepreneur_id FK
        bigint programme_accompagnement_id FK
        varchar statut_demande
        date date_demande
    }
    
    ACCOMPAGNEMENT_ACTIFS {
        bigint id PK
        bigint sae_id FK
        bigint entrepreneur_id FK
        bigint programme_accompagnement_id FK
        timestamp date_debut
        timestamp date_fin_prevue
        timestamp date_fin_reelle
        varchar statut
    }
    
    ENTREPRENEURS ||--o{ DEMANDE_ACCOMPAGNEMENTS : "soumet"
    ENTREPRENEURS ||--o{ ACCOMPAGNEMENT_ACTIFS : "bénéficie"
    PROGRAMME_ACCOMPAGNEMENTS ||--o{ DEMANDE_ACCOMPAGNEMENTS : "reçoit"
    PROGRAMME_ACCOMPAGNEMENTS ||--o{ ACCOMPAGNEMENT_ACTIFS : "active"
```

---

## Module 1 : Utilisateurs & Authentification

### Tables Principales

#### `type_users`
Table de référence pour les types d'utilisateurs.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `libelle` | VARCHAR | Nom du type (Admin, Responsable, Coach, Entrepreneur) |
| `description` | LONGTEXT | Description du rôle |
| `created_at` | TIMESTAMP | Date de création |
| `updated_at` | TIMESTAMP | Date de mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Types définis :**
- `Admin` : Administrateur système
- `Responsable` : Gestionnaire de SAE
- `Coach` : Mentor/Accompagnateur
- `Entrepreneur` : Porteur de projet

---

#### `users`
Table principale pour les utilisateurs (Responsables et Coachs).

| Colonne | Type | Index | Description |
|---------|------|-------|-------------|
| `id` | BIGINT | PK | Clé primaire |
| `type_user_id` | BIGINT | FK | Référence `type_users` |
| `sae_id` | BIGINT | FK | Référence `saes` (SAE principale) |
| `name` | VARCHAR | ✅ | Nom de famille |
| `prenom` | VARCHAR | ✅ | Prénom (nullable) |
| `email` | VARCHAR | UNIQUE | Email unique |
| `telephone` | VARCHAR | ✅ | Numéro de téléphone |
| `genre` | VARCHAR | - | Genre |
| `is_active` | BOOLEAN | ✅ | Compte actif (défaut: true) |
| `statut_approbation` | BOOLEAN | ✅ | Statut d'approbation (défaut: false) |
| `profession` | VARCHAR | - | Profession |
| `nationalite` | VARCHAR | - | Nationalité |
| `adresse` | VARCHAR | - | Adresse |
| `pays_residence` | VARCHAR | - | Pays de résidence |
| `conditions_utilisation` | BOOLEAN | - | Acceptation des conditions |
| `email_verified_at` | TIMESTAMP | - | Email vérifié |
| `password` | VARCHAR | - | Mot de passe hashé |
| `remember_token` | VARCHAR | - | Token de session |
| `created_at` | TIMESTAMP | - | Création |
| `updated_at` | TIMESTAMP | - | Mise à jour |
| `indicatif` | VARCHAR | - | Indicatif téléphonique (défaut: +228) |
| `requested_sae_id` | BIGINT | FK | SAE demandée (approbation en attente) |

**Relations :**
- `belongsTo` → `TypeUser`
- `belongsTo` → `Sae` (principale)
- `belongsToMany` → `Projet` (via `projet_user`)
- `belongsToMany` → `Sae` (secondaires, via `sae_user`)
- `hasMany` → `DemandeCoach`

---

#### `admins`
Table pour les administrateurs système.

| Colonne | Type | Index | Description |
|---------|------|-------|-------------|
| `id` | BIGINT | PK | Clé primaire |
| `nom` | VARCHAR | - | Nom |
| `prenom` | VARCHAR | - | Prénom |
| `email` | VARCHAR | UNIQUE | Email unique |
| `indicatif` | VARCHAR | - | Indicatif (défaut: +228) |
| `telephone` | VARCHAR | ✅ | Téléphone |
| `role` | VARCHAR | ✅ | Rôle admin |
| `is_active` | BOOLEAN | ✅ | Actif (défaut: true) |
| `statut_approbation` | BOOLEAN | ✅ | Approuvé (défaut: false) |
| `email_verified_at` | TIMESTAMP | - | Email vérifié |
| `password` | VARCHAR | - | Mot de passe |
| `remember_token` | VARCHAR | - | Token session |
| `created_at` | TIMESTAMP | - | Création |
| `updated_at` | TIMESTAMP | - | Mise à jour |

**Enum `role` :**
- `super_admin`
- `admin`

---

#### `partenaires`
Table pour les partenaires externes (investisseurs, incubateurs, mentors).

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `nom` | VARCHAR | Nom |
| `prenom` | VARCHAR | Prénom |
| `email` | VARCHAR UNIQUE | Email unique |
| `password` | VARCHAR | Mot de passe |
| `remember_token` | VARCHAR | Token session |
| `entreprise` | VARCHAR | Entreprise |
| `poste` | VARCHAR | Poste |
| `telephone` | VARCHAR | Téléphone |
| `site_web` | VARCHAR | Site web |
| `type_partenaire` | VARCHAR | Type (investisseur, incubateur, mentor...) |
| `secteur_activite` | VARCHAR | Secteur d'activité |
| `description` | TEXT | Description |
| `logo` | VARCHAR | Logo |
| `adresse` | VARCHAR | Adresse |
| `ville` | VARCHAR | Ville |
| `pays` | VARCHAR | Pays |
| `code_postal` | VARCHAR | Code postal |
| `is_active` | BOOLEAN | Actif (défaut: true) |
| `is_verified` | BOOLEAN | Vérifié (défaut: false) |
| `email_verified_at` | TIMESTAMP | Email vérifié |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

---

### Tables de Session et Sécurité

#### `sessions`
Gestion des sessions utilisateur.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | VARCHAR | Clé primaire |
| `user_id` | BIGINT | Référence utilisateur |
| `ip_address` | VARCHAR(45) | Adresse IP |
| `user_agent` | TEXT | User agent |
| `payload` | LONGTEXT | Données de session |
| `last_activity` | INTEGER | Dernière activité |

#### `password_reset_tokens`
Réinitialisation de mot de passe.

| Colonne | Type | Description |
|---------|------|-------------|
| `email` | VARCHAR | Clé primaire |
| `token` | VARCHAR | Token de réinitialisation |
| `created_at` | TIMESTAMP | Date de création |

#### `cache`
Cache applicatif (géré par Laravel).

#### `jobs`
File d'attente des jobs (géré par Laravel).

#### `notifications`
Notifications de l'application.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | VARCHAR | Clé primaire (UUID) |
| `notifiable_type` | VARCHAR | Modèle notifié |
| `notifiable_id` | BIGINT | ID du modèle |
| `type` | VARCHAR | Type de notification |
| `data` | TEXT | Données (JSON) |
| `read_at` | TIMESTAMP | Date de lecture |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

---

## Module 2 : SAE (Structures)

### Contexte
Les SAE (Structures d'Accompagnement à l'Entrepreneuriat) sont le cœur du système. Chaque SAE gère ses propres ressources, coachs, et programmes.

---

#### `saes`
Table principale des structures.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `nom_sae` | VARCHAR | Nom de la structure |
| `nom_universite` | VARCHAR | Université de rattachement |
| `email_sae` | VARCHAR | Email de contact |
| `logo` | VARCHAR | Chemin du logo |
| `vision` | TEXT | Vision stratégique |
| `mission` | TEXT | Mission |
| `objectifs` | TEXT | Objectifs |
| `services` | LONGTEXT | Services offerts |
| `description` | LONGTEXT | Description détaillée |
| `est_officiel` | BOOLEAN | SAE officielle (défaut: false) |
| `est_system_sae` | BOOLEAN | SAE système (défaut: false) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsToMany` → `TypeSae` (via `sae_type_sae`)
- `belongsToMany` → `TypeDocumentSae`
- `hasMany` → `DocumentsSae`
- `hasMany` → `User` (utilisateurs principaux)
- `hasMany` → `Form`
- `belongsToMany` → `Entrepreneur` (via `sae_entrepreneur`)
- `hasMany` → `ProgrammeAccompagnement`
- `belongsToMany` → `Projet` (via `projet_sae`)
- `hasMany` → `Evenement`
- `hasMany` → `Activite`
- `hasMany` → `Post`
- `hasMany` → `Cour`
- `belongsToMany` → `User` (secondaires, via `sae_user`)

**Cascade de suppression :**
Lorsqu'une SAE est supprimée :
- Suppression physique du logo
- Suppression : documents, formulaires, programmes, événements, activités, posts, cours
- Suppression : utilisateurs associés (coachs, responsables)
- Détachement : types de SAE, types de documents, entrepreneurs, projets

---

#### `type_saes`
Référentiel des types de structures.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `libelle` | VARCHAR | Libellé du type |
| `description` | LONGTEXT | Description |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Exemples :**
- Incubateur universitaire
- Pépinière d'entreprises
- Accélérateur
- Espace de coworking

---

#### `sae_type_sae`
Table de liaison SAE ↔ Types de SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` |
| `type_sae_id` | BIGINT FK | Référence `type_saes` |

---

#### `documents_saes`
Documents partagés par une SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` |
| `user_id` | BIGINT FK | Référence `users` (nullable) |
| `type_document_sae_id` | BIGINT FK | Référence `type_document_saes` |
| `titre_document` | VARCHAR | Titre du document |
| `chemin_document` | VARCHAR | Chemin du fichier |
| `text_du_lien` | VARCHAR | Texte du lien |
| `lien_drive` | LONGTEXT | Lien Google Drive |
| `est_public` | BOOLEAN | Public (défaut: false) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

---

#### `type_document_saes`
Types de documents.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `libelle` | VARCHAR | Libellé |
| `sae_id` | BIGINT FK | Référence `saes` |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

---

## Module 3 : Entrepreneurs

---

#### `entrepreneurs`
Table principale des entrepreneurs.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | SAE de provenance (nullable, SET NULL) |
| `nom` | VARCHAR | Nom |
| `prenom` | VARCHAR | Prénom |
| `email` | VARCHAR | Email unique |
| `password` | VARCHAR | Mot de passe hashé |
| `email_verified_at` | TIMESTAMP | Email vérifié |
| `genre` | VARCHAR | Genre |
| `telephone` | VARCHAR | Téléphone |
| `profession` | VARCHAR | Profession |
| `nationalite` | VARCHAR | Nationalité |
| `adresse` | VARCHAR | Adresse |
| `pays_residence` | VARCHAR | Pays de résidence |
| `statut_professionnel` | VARCHAR | Statut professionnel |
| `niveau_etude` | VARCHAR | Niveau d'étude |
| `domaine_etude` | VARCHAR | Domaine d'étude |
| `passions` | TEXT | Passions |
| `realisations_personnelles` | LONGTEXT | Réalisations |
| `motivation_projet` | LONGTEXT | Motivation |
| `plus_grande_faiblesse` | TEXT | Faiblesse |
| `indicatif` | VARCHAR | Indicatif téléphonique |
| `requested_sae_id` | BIGINT FK | SAE demandée (approbation en attente) |
| `statut_approbation` | BOOLEAN | Statut d'approbation |
| `remember_token` | VARCHAR | Token session |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Sae` (provenance)
- `belongsTo` → `Sae` (demandée, via `requested_sae_id`)
- `hasMany` → `DemandeAccompagnement`
- `hasManyThrough` → `Notation` (via `DemandeAccompagnement`)
- `hasMany` → `AccompagnementActif`
- `hasOne` → `Projet`
- `belongsToMany` → `Sae` (via `sae_entrepreneur`)
- `hasMany` → `FormResponse`

**Workflow d'approbation :**
1. L'entrepreneur s'inscrit avec `requested_sae_id`
2. `statut_approbation = false` (en attente)
3. La SAE approuve → `statut_approbation = true`, `sae_id = requested_sae_id`

**Cascade de suppression :**
- Suppression : demandes d'accompagnement, accompagnements actifs, projet
- Détachement : SAEs

---

#### `sae_entrepreneur`
Table de liaison SAE ↔ Entrepreneurs (historique des adhésions).

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` |
| `rejoint_le` | TIMESTAMP | Date d'adhésion |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

---

## Module 4 : Projets

---

#### `projets`
Table principale des projets entrepreneuriaux.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` (CASCADE DELETE) |
| `nom_du_projet` | VARCHAR | Nom du projet |
| `logo` | TEXT | Chemin du logo |
| `affiche` | TEXT | Chemin de l'affiche |
| `problematique` | TEXT | Problématique adressée |
| `presentation_produit_service` | LONGTEXT | Présentation |
| `segments_clients` | LONGTEXT | Segments clients |
| `proposition_valeur` | LONGTEXT | Proposition de valeur |
| `domaine_projet` | VARCHAR | Domaine |
| `odd` | VARCHAR | ODD (Objectifs de Développement Durable) |
| `resume_projet` | LONGTEXT | Résumé |
| `pitch_projet` | LONGTEXT | Pitch |
| `etape_actuelle` | VARCHAR | Étape actuelle |
| `niveau_accompagnement` | VARCHAR | Niveau d'accompagnement |
| `prochaines_etapes` | LONGTEXT | Prochaines étapes |
| `a_leve_des_fonds` | BOOLEAN | A levé des fonds (défaut: false) |
| `montant_levee_fonds` | DECIMAL(15,2) | Montant levé |
| `montant_investi` | DECIMAL(15,2) | Apport personnel |
| `ce_que_vous_avez_realise` | LONGTEXT | Réalisations |
| `blocages` | LONGTEXT | Blocages actuels |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Entrepreneur`
- `belongsToMany` → `User` (Coachs, via `projet_user`)
- `hasMany` → `LivrableProjet`
- `belongsToMany` → `Sae` (via `projet_sae`)
- `belongsToMany` → `ProgrammeAccompagnement` (via `projet_programme`)

**Cascade de suppression :**
- Suppression physique : logo, affiche
- Suppression : livrables (et fichiers associés)
- Détachement : coachs, SAEs, programmes

---

#### `projet_user`
Table de liaison Projet ↔ Coachs.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `projet_id` | BIGINT FK | Référence `projets` |
| `user_id` | BIGINT FK | Référence `users` (Coach) |

---

#### `projet_sae`
Table de liaison Projet ↔ SAEs.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `projet_id` | BIGINT FK | Référence `projets` |
| `sae_id` | BIGINT FK | Référence `saes` |

---

#### `projet_programme_accompagnement`
Table de liaison Projet ↔ Programmes.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `projet_id` | BIGINT FK | Référence `projets` |
| `programme_accompagnement_id` | BIGINT FK | Référence `programme_accompagnements` |

---

#### `business_plans`
Business plans des projets.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `projet_id` | BIGINT FK | Référence `projets` |
| `chemin_fichier` | VARCHAR | Chemin du business plan |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

---

## Module 5 : Accompagnement

---

#### `programme_accompagnements`
Programmes d'accompagnement proposés par les SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `nom_du_programme` | VARCHAR | Nom du programme |
| `description_du_programme` | VARCHAR | Description |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `form_id` | BIGINT FK | Référence `forms` (CASCADE DELETE) |
| `date_debut` | DATE | Date de début |
| `date_fin` | DATE | Date de fin |
| `debut_inscription` | DATE | Début des inscriptions |
| `fin_inscription` | DATE | Fin des inscriptions |
| `etat_de_fermeture` | BOOLEAN | Fermé aux inscriptions (défaut: false) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `Form`
- `hasMany` → `DemandeAccompagnement`
- `belongsToMany` → `Projet` (via `projet_programme_accompagnement`)

---

#### `demande_accompagnements`
Demandes d'adhésion des entrepreneurs aux programmes.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` (CASCADE DELETE) |
| `programme_accompagnement_id` | BIGINT FK | Référence `programme_accompagnements` (CASCADE DELETE) |
| `statut_demande` | VARCHAR | Statut (En_Attente, Accepte, Refuse) |
| `date_demande` | DATE | Date de la demande |
| `commentaire` | TEXT | Commentaire |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `Entrepreneur`
- `belongsTo` → `ProgrammeAccompagnement`
- `hasOne` → `Notation`
- `hasOne` → `FormResponse`

**Scopes :**
- `nonRefusees()` : Statut différent de Refuse
- `enAttente()` : Statut = En_Attente
- `acceptees()` : Statut = Accepte

---

#### `accompagnement_actifs`
Accompagnements en cours.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` (CASCADE DELETE) |
| `programme_accompagnement_id` | BIGINT FK | Référence `programme_accompagnements` (CASCADE DELETE) |
| `date_debut` | TIMESTAMP | Date de début |
| `date_fin_prevue` | TIMESTAMP | Date de fin prévue |
| `date_fin_reelle` | TIMESTAMP | Date de fin réelle |
| `statut` | VARCHAR | Statut (En_Cours, Termine, Abandonne, Annule) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Index :**
- `(entrepreneur_id, statut)` : Requêtes fréquentes

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `Entrepreneur`
- `belongsTo` → `ProgrammeAccompagnement`

**Scopes :**
- `enCours()` : Statut = En_Cours ET `date_fin_reelle` IS NULL
- `termines()` : Statut = Termine OU `date_fin_reelle` IS NOT NULL

---

## Module 6 : Livrables & Évaluation

---

#### `type_livrable_entrepreneurs`
Types de livrables requis par SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `libelle` | VARCHAR | Libellé du livrable |
| `est_obligatoire` | BOOLEAN | Obligatoire |
| `note_max` | INTEGER | Note maximale (défaut: 20) |
| `note_min_validation` | INTEGER | Note minimale pour validation (défaut: 10) |
| `niveau_concerne` | VARCHAR | Niveau concerné |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Sae`
- `hasMany` → `LivrableProjet`

---

#### `livrable_projets`
Livrables soumis par les projets.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `projet_id` | BIGINT FK | Référence `projets` (CASCADE DELETE) |
| `type_livrable_entrepreneur_id` | BIGINT FK | Référence `type_livrable_entrepreneurs` |
| `titre_livrable` | VARCHAR | Titre |
| `chemin_livrable` | VARCHAR | Chemin du fichier |
| `lien_drive` | LONGTEXT | Lien Drive |
| `statut` | VARCHAR | Statut (En_attente, Valide, Rejete, A_ameliorer) |
| `note` | DECIMAL | Note attribuée |
| `commentaire_evaluation` | TEXT | Commentaire d'évaluation |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `Projet`
- `belongsTo` → `TypeLivrableEntrepreneur`

---

#### `notations`
Évaluations des demandes d'accompagnement.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `demande_accompagnement_id` | BIGINT FK | Référence `demande_accompagnements` |
| `score` | TINYINT | Score de l'évaluation |
| `feedback` | LONGTEXT | Feedback |
| `observations` | LONGTEXT | Observations |
| `actions_correctives` | LONGTEXT | Actions correctives |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `DemandeAccompagnement`
- `belongsTo` → `Entrepreneur` (via `DemandeAccompagnement`)

---

## Module 7 : Formulaires Dynamiques

---

#### `forms`
Formulaires dynamiques générés par les SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `user_id` | BIGINT FK | Référence `users` (CASCADE DELETE) |
| `uuid` | VARCHAR UNIQUE | UUID unique (index) |
| `title` | VARCHAR | Titre |
| `description` | TEXT | Description |
| `image` | TEXT | Image du formulaire |
| `fichiers` | JSON | Fichiers joints |
| `corps_formulaire` | JSON | Définition des champs |
| `settings` | JSON | Paramètres avancés |
| `theme` | JSON | Personnalisation visuelle |
| `is_active` | BOOLEAN | Actif (défaut: true) |
| `allow_multiple_responses` | BOOLEAN | Réponses multiples |
| `collect_email` | BOOLEAN | Collecter email |
| `require_login` | BOOLEAN | Connexion requise |
| `closes_at` | DATETIME | Date de clôture |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Index :**
- `(user_id, is_active)` : `idx_user_active`
- `created_at` : `idx_created_at`

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `User`
- `hasMany` → `FormResponse`
- `hasOne` → `ProgrammeAccompagnement`

---

#### `form_responses`
Réponses aux formulaires.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `uuid` | VARCHAR UNIQUE | UUID unique (index) |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` (CASCADE DELETE) |
| `form_id` | BIGINT FK | Référence `forms` (CASCADE DELETE) |
| `demande_accompagnement_id` | BIGINT FK | Référence `demande_accompagnements` |
| `responses_data` | JSON | Toutes les réponses |
| `metadata` | JSON | Métadonnées |
| `respondent_email` | VARCHAR | Email (index) |
| `respondent_name` | VARCHAR | Nom |
| `ip_address` | VARCHAR | Adresse IP |
| `user_agent` | TEXT | User agent |
| `completion_time` | INTEGER | Temps en secondes |
| `is_complete` | BOOLEAN | Complet |
| `submitted_at` | TIMESTAMP | Soumission |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Index :**
- `(form_id, submitted_at)` : `idx_form_submitted`
- `respondent_email` : `idx_respondent_email`

**Relations :**
- `belongsTo` → `Form`
- `belongsTo` → `Entrepreneur`
- `belongsTo` → `DemandeAccompagnement`

---

## Module 8 : Événements

---

#### `evenements`
Événements organisés par les SAE.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `titre` | VARCHAR | Titre |
| `description` | LONGTEXT | Description |
| `affiche` | VARCHAR | Image de l'événement |
| `date_debut` | DATETIME | Date de début |
| `date_fin` | DATETIME | Date de fin |
| `lieu` | VARCHAR | Lieu |
| `statut` | VARCHAR | Statut (Brouillon, Publie, Termine, Annule) |
| `max_participants` | UNSIGNED INT | Capacité maximale |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Sae`
- `hasMany` → `Participant`
- `hasMany` → `Activite`

---

#### `activites`
Activités composant un événement.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `evenement_id` | BIGINT FK | Référence `evenements` (CASCADE DELETE) |
| `sae_id` | BIGINT FK | Référence `saes` |
| `titre` | VARCHAR | Titre |
| `description` | TEXT | Description |
| `date_debut` | DATETIME | Date de début |
| `date_fin` | DATETIME | Date de fin |
| `lieu` | VARCHAR | Lieu |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Evenement`
- `belongsTo` → `Sae`

---

#### `participants`
Participants aux événements.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `evenement_id` | BIGINT FK | Référence `evenements` (CASCADE DELETE) |
| `nom` | VARCHAR | Nom |
| `prenom` | VARCHAR | Prénom |
| `email` | VARCHAR | Email |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Evenement`

---

## Module 9 : Formation (Cours)

---

#### `cours`
Cours et formations.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `nom_du_cours` | VARCHAR | Nom du cours |
| `lien_video` | VARCHAR | Lien YouTube |
| `resume_du_cours` | LONGTEXT | Résumé |
| `est_public` | BOOLEAN | Public (défaut: false) |
| `etape_accompagnement` | VARCHAR | Étape concernée |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Sae`
- `hasMany` → `RessourceCour`

---

#### `ressource_cours`
Ressources pédagogiques des cours.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `cour_id` | BIGINT FK | Référence `cours` (CASCADE DELETE) |
| `chemin_de_la_ressource` | VARCHAR | Chemin du fichier |
| `lien_drive_de_la_ressource` | VARCHAR | Lien Drive |
| `type_de_la_ressource` | VARCHAR | Type (PDF, DOC, VIDEO...) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Cour`

---

## Module 10 : Blog & Contenu

---

#### `post_categories`
Catégories d'articles.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `name` | VARCHAR | Nom |
| `slug` | VARCHAR UNIQUE | Slug |
| `description` | TEXT | Description |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Sae`
- `hasMany` → `Post`

---

#### `posts`
Articles de blog.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `user_id` | BIGINT FK | Référence `users` (CASCADE DELETE) |
| `post_category_id` | BIGINT FK | Référence `post_categories` (CASCADE DELETE) |
| `title` | VARCHAR | Titre |
| `slug` | VARCHAR UNIQUE | Slug |
| `content` | LONGTEXT | Contenu |
| `thumbnail` | VARCHAR | Miniature |
| `status` | VARCHAR | Statut (brouillon, publie) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `User`
- `belongsTo` → `PostCategory`
- `belongsToMany` → `Tag` (via `post_tag`)

---

#### `tags`
Tags pour les articles.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `user_id` | BIGINT FK | Référence `users` (CASCADE DELETE) |
| `libelle` | VARCHAR | Libellé (index) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Relations :**
- `belongsTo` → `Sae`
- `belongsTo` → `User`
- `belongsToMany` → `Post` (via `post_tag`)

---

#### `post_tag`
Table de liaison Posts ↔ Tags.

| Colonne | Type | Description |
|---------|------|-------------|
| `post_id` | BIGINT FK | Référence `posts` |
| `tag_id` | BIGINT FK | Référence `tags` |

---

## Module 11 : Coaching Secondaire

---

#### `demande_coaches`
Demandes de coachs pour rejoindre d'autres SAEs.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `coach_id` | BIGINT FK | Référence `users` (CASCADE DELETE) |
| `entrepreneur_id` | BIGINT FK | Référence `entrepreneurs` (CASCADE DELETE) |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `programme_accompagnement_id` | BIGINT FK | Référence `programme_accompagnements` (NULL ON DELETE) |
| `statut` | VARCHAR | Statut (En_Attente, Accepte, Refuse) |
| `message_coach` | TEXT | Message du coach |
| `commentaire_responsable` | TEXT | Commentaire du responsable |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |
| `deleted_at` | TIMESTAMP | Soft delete |

**Relations :**
- `belongsTo` → `User` (Coach)
- `belongsTo` → `Entrepreneur`
- `belongsTo` → `Sae`
- `belongsTo` → `ProgrammeAccompagnement`

---

#### `sae_user`
Table de liaison pour les SAEs secondaires.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `sae_id` | BIGINT FK | Référence `saes` (CASCADE DELETE) |
| `user_id` | BIGINT FK | Référence `users` (CASCADE DELETE) |
| `role` | VARCHAR | Rôle (coach, assistant...) |
| `date_debut` | DATETIME | Date de début (défaut: now) |
| `date_fin` | DATETIME | Date de fin |
| `is_active` | BOOLEAN | Actif (défaut: true) |
| `created_at` | TIMESTAMP | Création |
| `updated_at` | TIMESTAMP | Mise à jour |

**Contraintes :**
- UNIQUE `(user_id, sae_id)` : Empêche les doublons

---

## Module 12 : Référentiels

### Tables déjà documentées dans les modules précédents :

| Table | Module | Description |
|-------|--------|-------------|
| `type_users` | Module 1 | Types d'utilisateurs |
| `type_saes` | Module 2 | Types de SAE |
| `type_document_saes` | Module 2 | Types de documents |
| `type_livrable_entrepreneurs` | Module 6 | Types de livrables |

---

## Tables Système

### `migrations`
Suivi des migrations.

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT | Clé primaire |
| `migration` | VARCHAR | Nom de la migration |
| `batch` | INTEGER | Batch d'exécution |

---

## Flux de Données

### Workflow d'Inscription et d'Accompagnement

```mermaid
flowchart TD
    A[Inscription Entrepreneur] --> B{SAE choisie ?}
    B -->|Oui| C[Création avec requested_sae_id]
    B -->|Non| D[Inscription indépendante]
    C --> E[statut_approbation = false]
    E --> F[Attente validation SAE]
    F --> G{SAE approuve ?}
    G -->|Oui| H[statut_approbation = true]
    G -->|Non| I[Inscription refusée]
    H --> J[Création Projet]
    J --> K[Soumission Demande d'Accompagnement]
    K --> L{Demande acceptée ?}
    L -->|Oui| M[Création Accompagnement Actif]
    L -->|Non| N[Demande refusée]
    M --> O[Assignation Coach]
    O --> P[Soumission Livrables]
    P --> Q[Évaluation par Coach]
    Q --> R{Livrables validés ?}
    R -->|Oui| S[Passer au niveau supérieur]
    R -->|Non| T[Corrections demandées]
    T --> P
    S --> U{Niveau maximum ?}
    U -->|Non| P
    U -->|Oui| V[Clôture Accompagnement]
```

### Cycle de Vie d'un Projet

```mermaid
flowchart LR
    A[Idée] --> B[Préincubation]
    B --> C[Incubation]
    C --> D[Accélération]
    D --> E[Financement]
    E --> F[Autonomie]
    
    B -.->|Livrables validés| C
    C -.->|Livrables validés| D
    D -.->|Livrables validés| E
    
    B x-.->|Échec| Z[Abandon]
    C x-.->|Échec| Z
    D x-.->|Échec| Z
```

---

## Règles Métier

### Module Entrepreneurs

| ID | Règle | Description |
|----|-------|-------------|
| ENT-01 | Unicité email | Un email ne peut être utilisé que par un seul entrepreneur |
| ENT-02 | Approbation requise | Un entrepreneur ne peut accéder au panel qu'après approbation SAE |
| ENT-03 | SAE unique | Un entrepreneur ne peut appartenir qu'à une SAE à la fois |
| ENT-04 | Projet unique | Un entrepreneur ne peut avoir qu'un seul projet actif |

### Module Projets

| ID | Règle | Description |
|----|-------|-------------|
| PRJ-01 | Progression séquentielle | Les niveaux doivent être parcourus dans l'ordre : Préincubation → Incubation → Accélération → Financement |
| PRJ-02 | Validation obligatoire | Le passage au niveau supérieur requiert 100% des livrables obligatoires validés |
| PRJ-03 | Note minimale | Un livrable est validé si note >= note_min_validation du type |
| PRJ-04 | Coachs multiples | Un projet peut avoir plusieurs coachs assignés |

### Module Accompagnement

| ID | Règle | Description |
|----|-------|-------------|
| ACC-01 | Demande unique | Un entrepreneur ne peut avoir qu'une demande en attente par SAE |
| ACC-02 | Accompagnement unique | Un entrepreneur ne peut avoir qu'un accompagnement actif à la fois |
| ACC-03 | Programme requis | Toute demande doit être associée à un programme d'accompagnement |

### Module Livrables

| ID | Règle | Description |
|----|-------|-------------|
| LIV-01 | Type par SAE | Chaque SAE définit ses propres types de livrables |
| LIV-02 | Niveau concerné | Chaque type de livrable est associé à un niveau d'accompagnement |
| LIV-03 | Suppression physique | La suppression d'un livrable entraîne la suppression du fichier associé |

### Module Formulaires

| ID | Règle | Description |
|----|-------|-------------|
| FRM-01 | UUID unique | Chaque formulaire possède un UUID unique pour le partage |
| FRM-02 | Date de clôture | Un formulaire fermé n'accepte plus de réponses |
| FRM-03 | Réponses multiples | Le paramètre allow_multiple_responses contrôle les soumissions multiples |

---

## Sécurité et Permissions

### Matrice des Permissions par Rôle

| Table | Admin | Responsable SAE | Coach | Entrepreneur | Partenaire |
|-------|-------|-----------------|-------|--------------|------------|
| `users` | CRUD | CRUD (SAE) | Read | - | - |
| `entrepreneurs` | CRUD | CRUD (SAE) | Read (projets) | CRUD (soi) | - |
| `projets` | CRUD | CRUD (SAE) | CRUD (assignés) | CRUD (soi) | Read |
| `livrable_projets` | CRUD | CRUD | CRUD (notation) | CRUD (soi) | - |
| `notations` | CRUD | CRUD | CRUD (assignés) | Read | - |
| `demande_accompagnements` | CRUD | CRUD | - | CRUD (soi) | - |
| `accompagnement_actifs` | CRUD | CRUD | Read | Read (soi) | - |
| `programme_accompagnements` | CRUD | CRUD (SAE) | Read | Read | - |
| `forms` | CRUD | CRUD (SAE) | Read | Read/Submit | - |
| `evenements` | CRUD | CRUD (SAE) | Read | Read/Inscribe | Read |
| `cours` | CRUD | CRUD (SAE) | Read | Read | Read |
| `posts` | CRUD | CRUD (SAE) | Read | Read | Read |
| `documents_saes` | CRUD | CRUD (SAE) | Read | Read (public) | Read |

### Politiques (Policies)

| Policy | Fichier | Description |
|--------|---------|-------------|
| `CoursPolicy` | `app/Policies/CoursPolicy.php` | Contrôle l'accès aux cours |
| `RessourceCourPolicy` | `app/Policies/RessourceCourPolicy.php` | Contrôle l'accès aux ressources de cours |

### Règles d'Accès par Panel

```php
// Exemple: User.canAccessPanel()
if ($panel->getId() === 'saes' && $this->isResponsable()) {
    return true;
}
if ($panel->getId() === 'coachs' && $this->isCoach()) {
    return true;
}
// ...
```

---

## Contraintes et Validations

### Contraintes d'Unicité

| Table | Colonne(s) | Message d'erreur |
|-------|-----------|------------------|
| `users` | `email` | "Cet email est déjà utilisé" |
| `admins` | `email` | "Cet email est déjà utilisé" |
| `entrepreneurs` | `email` | "Cet email est déjà utilisé" |
| `partenaires` | `email` | "Cet email est déjà utilisé" |
| `saes` | `email_sae` | "Cet email SAE est déjà utilisé" |
| `posts` | `slug` | "Ce slug est déjà utilisé" |
| `post_categories` | `slug` | "Ce slug est déjà utilisé" |
| `forms` | `uuid` | "Cet UUID est déjà utilisé" |
| `sae_user` | `(user_id, sae_id)` | "L'utilisateur appartient déjà à cette SAE" |

### Contraintes de Clés Étrangères

| Table Enfant | Colonne FK | Table Parent | Action onDelete |
|-------------|-----------|-------------|-----------------|
| `users` | `type_user_id` | `type_users` | RESTRICT |
| `users` | `sae_id` | `saes` | SET NULL |
| `entrepreneurs` | `sae_id` | `saes` | SET NULL |
| `projets` | `entrepreneur_id` | `entrepreneurs` | CASCADE |
| `livrable_projets` | `projet_id` | `projets` | CASCADE |
| `demande_accompagnements` | `entrepreneur_id` | `entrepreneurs` | CASCADE |
| `accompagnement_actifs` | `entrepreneur_id` | `entrepreneurs` | CASCADE |
| `forms` | `sae_id` | `saes` | CASCADE |
| `evenements` | `sae_id` | `saes` | CASCADE |
| `cours` | `sae_id` | `saes` | CASCADE |
| `posts` | `sae_id` | `saes` | CASCADE |

### Validations Applicatives

| Champ | Règle | Message |
|-------|-------|---------|
| `users.email` | email valide, unique | "Veuillez entrer un email valide" |
| `users.telephone` | format international | "Format de téléphone invalide" |
| `projets.montant_levee_fonds` | >= 0 | "Le montant ne peut être négatif" |
| `livrable_projets.note` | 0 <= note <= note_max | "Note hors intervalle valide" |
| `evenements.date_fin` | >= date_debut | "La date de fin doit être après la date de début" |
| `programme_accompagnements.date_fin` | >= date_debut | "La date de fin doit être après la date de début" |

---

## Performance et Index

### Index Existants

| Table | Index | Colonnes | Type |
|-------|-------|----------|------|
| `users` | - | `name` | Simple |
| `users` | - | `prenom` | Simple |
| `users` | - | `email` | UNIQUE |
| `users` | - | `telephone` | Simple |
| `users` | - | `is_active` | Simple |
| `users` | - | `statut_approbation` | Simple |
| `forms` | `idx_user_active` | `(user_id, is_active)` | Composite |
| `forms` | `idx_created_at` | `created_at` | Simple |
| `form_responses` | `idx_form_submitted` | `(form_id, submitted_at)` | Composite |
| `form_responses` | `idx_respondent_email` | `respondent_email` | Simple |
| `accompagnement_actifs` | - | `(entrepreneur_id, statut)` | Composite |
| `tags` | - | `libelle` | Simple |

### Index Recommandés (À ajouter)

| Table | Colonnes | Justification | Priorité |
|-------|----------|---------------|----------|
| `projets` | `etape_actuelle` | Filtrage fréquent par étape | 🔴 Haute |
| `projets` | `domaine_projet` | Filtrage par domaine | 🔴 Haute |
| `demande_accompagnements` | `statut_demande` | Requêtes de statut fréquentes | 🔴 Haute |
| `livrable_projets` | `statut` | Filtrage par statut | 🔴 Haute |
| `entrepreneurs` | `statut_approbation` | Filtrage des approbations en attente | 🟠 Moyenne |
| `evenements` | `statut` | Filtrage par statut | 🟠 Moyenne |
| `posts` | `status` | Filtrage par statut de publication | 🟠 Moyenne |
| `cours` | `est_public` | Filtrage des cours publics | 🟢 Basse |

### Requêtes à Optimiser

| Requête | Problème | Solution |
|---------|----------|----------|
| Listing projets avec livrables | Risque N+1 | Utiliser `with('livrables')` |
| Comptage entrepreneurs par SAE | Sous-requête | Ajouter colonne `entrepreneurs_count` |
| Historique des accompagnements | Jointures multiples | Index composites |
| Recherche full-text posts | LIKE lent | Index full-text ou Elasticsearch |

---

## Requêtes SQL Courantes

### Utilisateurs

```sql
-- Tous les coachs d'une SAE
SELECT u.* FROM users u
JOIN type_users tu ON u.type_user_id = tu.id
WHERE u.sae_id = ? AND tu.libelle = 'Coach';

-- Coachs en attente d'approbation
SELECT * FROM users 
WHERE statut_approbation = false 
AND type_user_id = (SELECT id FROM type_users WHERE libelle = 'Coach');

-- Utilisateurs avec leurs SAEs secondaires
SELECT u.*, GROUP_CONCAT(s.nom_sae) as saes_secondaires
FROM users u
LEFT JOIN sae_user su ON u.id = su.user_id
LEFT JOIN saes s ON su.sae_id = s.id
WHERE u.id = ?
GROUP BY u.id;
```

### Entrepreneurs

```sql
-- Entrepreneurs en attente d'approbation pour une SAE
SELECT e.* FROM entrepreneurs e
WHERE e.requested_sae_id = ? AND e.statut_approbation = false;

-- Entrepreneurs par SAE (avec historique)
SELECT e.*, s.nom_sae, se.rejoint_le
FROM entrepreneurs e
JOIN sae_entrepreneur se ON e.id = se.entrepreneur_id
JOIN saes s ON se.sae_id = s.id
WHERE s.id = ?;

-- Nombre d'entrepreneurs par statut
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN statut_approbation = true THEN 1 ELSE 0 END) as approuves,
    SUM(CASE WHEN statut_approbation = false THEN 1 ELSE 0 END) as en_attente
FROM entrepreneurs;
```

### Projets

```sql
-- Projets par étape d'accompagnement
SELECT etape_actuelle, COUNT(*) as nombre
FROM projets
GROUP BY etape_actuelle;

-- Projets avec leurs coachs
SELECT p.*, GROUP_CONCAT(u.name, ' ', u.prenom) as coachs
FROM projets p
LEFT JOIN projet_user pu ON p.id = pu.projet_id
LEFT JOIN users u ON pu.user_id = u.id
GROUP BY p.id;

-- Projets ayant levé des fonds
SELECT * FROM projets 
WHERE a_leve_des_fonds = true 
ORDER BY montant_levee_fonds DESC;

-- Taux de réussite par SAE
SELECT 
    s.nom_sae,
    COUNT(DISTINCT p.id) as total_projets,
    SUM(CASE WHEN p.etape_actuelle IN ('Acceleration', 'Financement') THEN 1 ELSE 0 END) as projets_avances,
    ROUND(SUM(CASE WHEN p.etape_actuelle IN ('Acceleration', 'Financement') THEN 1 ELSE 0 END) * 100.0 / COUNT(DISTINCT p.id), 2) as taux_reussite
FROM saes s
LEFT JOIN projets p ON s.id = p.sae_id -- ou via projet_sae
GROUP BY s.id;
```

### Accompagnement

```sql
-- Demandes en attente par SAE
SELECT sae_id, COUNT(*) as en_attente
FROM demande_accompagnements
WHERE statut_demande = 'en_attente'
GROUP BY sae_id;

-- Accompagnements actifs
SELECT a.*, e.nom, e.prenom, s.nom_sae, p.nom_du_programme
FROM accompagnement_actifs a
JOIN entrepreneurs e ON a.entrepreneur_id = e.id
JOIN saes s ON a.sae_id = s.id
JOIN programme_accompagnements p ON a.programme_accompagnement_id = p.id
WHERE a.statut = 'en_cours';

-- Durée moyenne d'accompagnement
SELECT 
    programme_accompagnement_id,
    AVG(DATEDIFF(date_fin_reelle, date_debut)) as duree_moyenne_jours
FROM accompagnement_actifs
WHERE date_fin_reelle IS NOT NULL
GROUP BY programme_accompagnement_id;
```

### Livrables

```sql
-- Livrables par statut pour un projet
SELECT statut, COUNT(*) as nombre
FROM livrable_projets
WHERE projet_id = ?
GROUP BY statut;

-- Taux de validation par type de livrable
SELECT 
    tle.libelle,
    COUNT(*) as total,
    SUM(CASE WHEN lp.statut = 'valide' THEN 1 ELSE 0 END) as valides,
    ROUND(SUM(CASE WHEN lp.statut = 'valide' THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) as taux_validation
FROM type_livrable_entrepreneurs tle
LEFT JOIN livrable_projets lp ON tle.id = lp.type_livrable_entrepreneur_id
WHERE tle.sae_id = ?
GROUP BY tle.id;

-- Notes moyennes par projet
SELECT 
    p.nom_du_projet,
    AVG(lp.note) as note_moyenne,
    COUNT(lp.id) as livrables_evalues
FROM projets p
JOIN livrable_projets lp ON p.id = lp.projet_id
WHERE lp.note IS NOT NULL
GROUP BY p.id;
```

### Événements

```sql
-- Événements à venir
SELECT * FROM evenements
WHERE date_debut >= NOW()
AND statut = 'publie'
ORDER BY date_debut ASC;

-- Participants par événement
SELECT e.titre, COUNT(p.id) as nombre_participants
FROM evenements e
LEFT JOIN participants p ON e.id = p.evenement_id
GROUP BY e.id;

-- Taux de remplissage des événements
SELECT 
    titre,
    max_participants,
    (SELECT COUNT(*) FROM participants WHERE evenement_id = evenements.id) as inscrits,
    ROUND((SELECT COUNT(*) FROM participants WHERE evenement_id = evenements.id) * 100.0 / max_participants, 2) as taux_remplissage
FROM evenements
WHERE max_participants > 0;
```

---

## Exemples de Données

### Insertion d'une SAE

```sql
INSERT INTO saes (
    nom_sae, nom_universite, email_sae, logo, 
    vision, mission, objectifs, services, description,
    est_officiel, created_at, updated_at
) VALUES (
    'Incubateur Universitaire de Lomé',
    'Université de Lomé',
    'contact@incubateur-ul.tg',
    'logos/saes/incubateur-ul.png',
    'Devenir le leader de l''accompagnement entrepreneurial en Afrique de l''Ouest',
    'Accompagner les porteurs de projets de l''idée à la concrétisation',
    'Former 500 entrepreneurs d''ici 2030',
    'Formation, Mentorat, Financement, Hébergement',
    'L''incubateur universitaire de Lomé accompagne...',
    true,
    NOW(),
    NOW()
);
```

### Insertion d'un Utilisateur (Coach)

```sql
-- Récupérer l'ID du type Coach
SET @type_coach_id = (SELECT id FROM type_users WHERE libelle = 'Coach');

-- Insérer le coach
INSERT INTO users (
    type_user_id, sae_id, name, prenom, email, telephone,
    genre, profession, nationalite, password, is_active,
    statut_approbation, created_at, updated_at
) VALUES (
    @type_coach_id,
    1, -- ID de la SAE
    'KOFFI',
    'Jean-Pierre',
    'jp.koffi@email.tg',
    '+22892407089',
    'M',
    'Coach en entrepreneuriat',
    'Togolaise',
    '$2y$12$hashed_password_here',
    true,
    true,
    NOW(),
    NOW()
);
```

### Insertion d'un Entrepreneur

```sql
INSERT INTO entrepreneurs (
    nom, prenom, email, password, genre, telephone,
    profession, nationalite, adresse, pays_residence,
    statut_professionnel, niveau_etude, domaine_etude,
    requested_sae_id, statut_approbation, created_at, updated_at
) VALUES (
    'ADJOVI',
    'Marie-Claire',
    'marie.adjovi@email.tg',
    '$2y$12$hashed_password_here',
    'F',
    '+22897123456',
    'Étudiante',
    'Togolaise',
    'Quartier Agoè, Lomé',
    'Togo',
    'Étudiant',
    'Master',
    'Informatique',
    1, -- SAE demandée
    false, -- En attente d'approbation
    NOW(),
    NOW()
);
```

### Insertion d'un Projet

```sql
INSERT INTO projets (
    entrepreneur_id, nom_du_projet, domaine_projet,
    problematique, presentation_produit_service,
    segments_clients, proposition_valeur,
    etape_actuelle, niveau_accompagnement,
    a_leve_des_fonds, montant_investi,
    created_at, updated_at
) VALUES (
    1, -- ID entrepreneur
    'AgriTech Togo',
    'Agriculture & Technologie',
    'Les petits agriculteurs ont du mal à accéder aux marchés',
    'Plateforme de mise en relation agriculteurs-acheteurs',
    'Petits agriculteurs, coopératives, acheteurs grossistes',
    'Réduire les intermédiaires et augmenter les revenus des agriculteurs',
    'Preincubation',
    'Preincubation',
    false,
    500000, -- 500 000 FCFA
    NOW(),
    NOW()
);
```

### Insertion d'un Programme d'Accompagnement

```sql
INSERT INTO programme_accompagnements (
    sae_id, form_id, nom_du_programme, description_du_programme,
    date_debut, date_fin, debut_inscription, fin_inscription,
    etat_de_fermeture, created_at, updated_at
) VALUES (
    1, -- SAE
    1, -- Formulaire de candidature
    'Promo 2026 - Incubation',
    'Programme d''incubation de 6 mois pour startups tech',
    '2026-04-01',
    '2026-09-30',
    '2026-03-01',
    '2026-03-31',
    false,
    NOW(),
    NOW()
);
```

### Insertion d'une Demande d'Accompagnement

```sql
INSERT INTO demande_accompagnements (
    sae_id, entrepreneur_id, programme_accompagnement_id,
    statut_demande, date_demande, created_at, updated_at
) VALUES (
    1, -- SAE
    1, -- Entrepreneur
    1, -- Programme
    'en_attente',
    '2026-03-15',
    NOW(),
    NOW()
);
```

---

## Intégrations et API

### Services Externes

| Service | Table | Usage | Configuration |
|---------|-------|-------|---------------|
| **YouTube** | `cours.lien_video` | Intégration vidéos de formation | API publique |
| **Google Drive** | `livrable_projets.lien_drive`, `documents_saes.lien_drive` | Stockage documents | OAuth 2.0 |
| **Email (SMTP)** | Toutes tables | Notifications transactionnelles | `config/mail.php` |
| **Storage (S3/Local)** | `*.logo`, `*.affiche`, `*.chemin_*` | Stockage fichiers | `config/filesystems.php` |

### Endpoints d'API (Routes)

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/api/events` | Liste des événements | Public |
| GET | `/api/events/{id}` | Détail d'un événement | Public |
| POST | `/api/events/{id}/participants` | Inscription à un événement | Public |
| GET | `/api/articles` | Liste des articles | Public |
| GET | `/api/projects` | Liste des projets | Public |
| GET | `/api/structures` | Liste des SAE | Public |

### Webhooks (À implémenter)

| Événement | URL | Payload |
|-----------|-----|---------|
| `entrepreneur.registered` | `POST /webhooks/entrepreneur` | `{ entrepreneur_id, email, sae_id }` |
| `projet.created` | `POST /webhooks/projet` | `{ projet_id, entrepreneur_id, nom }` |
| `livrable.submitted` | `POST /webhooks/livrable` | `{ livrable_id, projet_id, statut }` |

---

## Maintenance

### Sauvegarde

```bash
# Sauvegarde complète de la base de données
mysqldump -u root -p entreprenariat_iyba > backup_$(date +%Y%m%d_%H%M%S).sql

# Via Artisan (si package installé)
php artisan backup:run

# Sauvegarde partielle (tables métier uniquement)
mysqldump -u root -p entreprenariat_iyba \
  saes entrepreneurs projets users demande_accompagnements \
  > backup_metier_$(date +%Y%m%d_%H%M%S).sql
```

### Restauration

```bash
# Restaurer une sauvegarde
mysql -u root -p entreprenariat_iyba < backup_YYYYMMDD_HHMMSS.sql

# Via Artisan
php artisan backup:restore --backup-name=backup_YYYYMMDD_HHMMSS.sql
```

### Nettoyage

```bash
# Supprimer les sessions expirées
php artisan session:flush

# Nettoyer les notifications lues (> 30 jours)
DELETE FROM notifications 
WHERE read_at IS NOT NULL 
AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

# Archiver les accompagnements terminés (> 1 an)
UPDATE accompagnement_actifs
SET statut = 'archive'
WHERE statut = 'termine'
AND date_fin_reelle < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

### Audit

```sql
-- Soft deletes récents
SELECT 'entrepreneurs' as table_name, COUNT(*) as count FROM entrepreneurs WHERE deleted_at IS NOT NULL AND deleted_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
UNION ALL
SELECT 'projets', COUNT(*) FROM projets WHERE deleted_at IS NOT NULL AND deleted_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
UNION ALL
SELECT 'users', COUNT(*) FROM users WHERE deleted_at IS NOT NULL AND deleted_at > DATE_SUB(NOW(), INTERVAL 7 DAY);

-- Données orphelines (à vérifier avant suppression)
SELECT * FROM livrable_projets lp
LEFT JOIN projets p ON lp.projet_id = p.id
WHERE p.id IS NULL;
```

### Commandes Artisan Utiles

```bash
# Optimisation
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Base de données
php artisan migrate:status
php artisan db:show
php artisan db:table users
php artisan db:seed

# Queue (si utilisée)
php artisan queue:restart
php artisan queue:flush  # Supprime les jobs failed > 24h
```

---

## Références Codebase

### Mapping Tables ↔ Fichiers

| Table | Modèle | Factory | Seeder | Policy |
|-------|--------|---------|--------|--------|
| `type_users` | `TypeUser.php` | `TypeUserFactory.php` | - | - |
| `users` | `User.php` | `UserFactory.php` | - | - |
| `admins` | `Admin.php` | `AdminFactory.php` | `AdminSeeder.php` | - |
| `partenaires` | `Partenaire.php` | - | - | - |
| `saes` | `Sae.php` | `SaeFactory.php` | - | - |
| `type_saes` | `TypeSae.php` | `TypeSaeFactory.php` | `TypeSaeSeeder.php` | - |
| `entrepreneurs` | `Entrepreneur.php` | `EntrepreneurFactory.php` | - | - |
| `projets` | `Projet.php` | `ProjetFactory.php` | - | - |
| `livrable_projets` | `LivrableProjet.php` | `LivrableProjetFactory.php` | - | - |
| `type_livrable_entrepreneurs` | `TypeLivrableEntrepreneur.php` | `TypeLivrableEntrepreneurFactory.php` | - | - |
| `demande_accompagnements` | `DemandeAccompagnement.php` | `DemandeAccompagnementFactory.php` | - | - |
| `programme_accompagnements` | `ProgrammeAccompagnement.php` | `ProgrammeAccompagnementFactory.php` | - | - |
| `accompagnement_actifs` | `AccompagnementActif.php` | `AccompagnementActifFactory.php` | - | - |
| `notations` | `Notation.php` | `NotationFactory.php` | - | - |
| `forms` | `Form.php` | `FormulaireFactory.php` | `FormSeeder.php` | - |
| `form_responses` | `FormResponse.php` | `FormResponseFactory.php` | - | - |
| `evenements` | `Evenement.php` | `EvenementFactory.php` | - | - |
| `activites` | `Activite.php` | `ActiviteFactory.php` | - | - |
| `participants` | `Participant.php` | `ParticipantFactory.php` | - | - |
| `cours` | `Cour.php` | `CourFactory.php` | - | `CoursPolicy.php` |
| `ressource_cours` | `RessourceCour.php` | `RessourceCourFactory.php` | - | `RessourceCourPolicy.php` |
| `posts` | `Post.php` | `PostFactory.php` | `PostSeeder.php` | - |
| `post_categories` | `PostCategory.php` | `PostCategoryFactory.php` | - | - |
| `tags` | `Tag.php` | `TagFactory.php` | - | - |
| `documents_saes` | `DocumentsSae.php` | `DocumentsSaeFactory.php` | - | - |
| `type_document_saes` | `TypeDocumentSae.php` | `TypeDocumentSaeFactory.php` | - | - |
| `demande_coaches` | `DemandeCoach.php` | - | - | - |
| `business_plans` | `BusinessPlan.php` | `BusinessPlanFactory.php` | - | - |

### Seeders Disponibles

| Seeder | Description |
|--------|-------------|
| `DatabaseSeeder.php` | Seeder principal |
| `CompleteDatabaseSeeder.php` | Peuplement complet de la base |
| `DemoSeeder.php` | Données de démonstration |
| `TypeUserSeeder.php` | Types d'utilisateurs (Admin, Coach, etc.) |
| `TypeSaeSeeder.php` | Types de SAE |
| `AdminSeeder.php` | Administrateur par défaut |
| `FormSeeder.php` | Formulaires d'exemple |
| `PostSeeder.php` | Articles de blog |
| `OutilsSeeder.php` | Données d'outillage |

### Chemins Importants

```
app/
├── Models/              # Tous les modèles Eloquent
├── Filament/            # Resources, Pages, Widgets Filament
├── Providers/Filament/  # Configuration des panels
├── Policies/            # Politiques d'autorisation
└── Enums/               # Énumérations

database/
├── migrations/          # 54 migrations
├── factories/           # 31 factories
└── seeders/             # 9 seeders

config/
├── database.php         # Configuration DB
├── filament.php         # Configuration Filament
└── auth.php             # Configuration authentification
```

---

## Historique des Migrations

### Par Module

#### Module Utilisateurs
| Migration | Date | Description |
|-----------|------|-------------|
| `create_type_users_table` | 0000_01_01 | Création table types d'utilisateurs |
| `create_users_table` | 2025_08_12 | Création table users + sessions + password_reset |
| `create_admins_table` | 2025_10_15 | Création table admins |
| `create_partenaires_table` | 2026_01_20 | Création table partenaires |
| `add_indicatif_column_in_user_and_entrepreneur_table` | 2025_10_09 | Ajout indicatif téléphonique |

#### Module SAE
| Migration | Date | Description |
|-----------|------|-------------|
| `create_saes_table` | 2025_08_11 | Création table SAE |
| `create_type_saes_table` | 2025_08_13 | Types de SAE |
| `create_sae_type_sae` | 2025_08_13 | Table de liaison types SAE |
| `create_type_document_saes_table` | 2025_08_13 | Types de documents |
| `create_documents_saes_table` | 2025_08_13 | Documents des SAE |
| `add_sae_id_in_type_document_saes_table` | 2025_10_15 | Lien documents ↔ SAE |
| `make_saes_fields_nullable` | 2026_02_16 | Champs SAE optionnels |
| `add_est_officiel_to_saes_table` | 2026_02_16 | SAE officielles |
| `add_is_system_sae_to_saes_table` | 2026_02_17 | SAE système |

#### Module Entrepreneurs
| Migration | Date | Description |
|-----------|------|-------------|
| `create_entrepreneurs_table` | 2025_08_13 | Création table entrepreneurs |
| `create_sae_entrepreneur` | 2025_08_24 | Table de liaison SAE-Entrepreneurs |
| `add_requested_sae_id_and_approval_to_entrepreneurs_table` | 2026_03_22 | Workflow approbation |
| `make_sae_id_nullable_in_entrepreneurs_table` | 2026_03_23 | SAE optionnelle |

#### Module Projets
| Migration | Date | Description |
|-----------|------|-------------|
| `create_projets_table` | 2025_08_13 | Création table projets |
| `create_projet_sae` | 2025_08_24 | Table de liaison Projets-SAE |
| `create_projet_user` | 2025_09_10 | Table de liaison Projets-Coachs |
| `add_niveau_accompagnement_column_in_projets_table` | - | Niveau d'accompagnement |

#### Module Accompagnement
| Migration | Date | Description |
|-----------|------|-------------|
| `create_programme_accompagnements_table` | 2025_08_13 | Programmes d'accompagnement |
| `create_demande_accompagnements_table` | 2025_08_13 | Demandes d'accompagnement |
| `create_accompagnement_actifs_table` | 2025_10_04 | Accompagnements actifs |
| `add_commentaire_field_in_demande_accompagnements_table` | 2025_10_08 | Commentaire sur demandes |

#### Module Livrables
| Migration | Date | Description |
|-----------|------|-------------|
| `create_type_livrable_entrepreneurs_table` | 2025_08_13 | Types de livrables |
| `create_livrable_projets_table` | 2025_08_13 | Livrables des projets |
| `add_statut_commentaire_note_to_livrable_projets_table` | 2026_02_13 | Statut, commentaire, note |
| `add_note_max_and_note_min_validation_to_type_livrable_entrepreneurs_table` | 2026_02_13 | Seuil de notation |

#### Module Formulaires
| Migration | Date | Description |
|-----------|------|-------------|
| `create_forms_table` | 2025_08_13 | Formulaires dynamiques |
| `create_form_responses_table` | 2025_09_30 | Réponses aux formulaires |
| `add_demande_accompagnement_id_to_form_responses_table` | 2025_12_12 | Lien réponses ↔ demandes |

#### Module Événements
| Migration | Date | Description |
|-----------|------|-------------|
| `create_evenements_table` | 2025_09_19 | Événements |
| `create_activites_table` | 2025_09_19 | Activités |
| `create_participants_table` | 2025_09_19 | Participants |
| `add_affiche_to_evenements_table` | 2026_03_17 | Affiche des événements |
| `add_sae_id_in_activites_table` | 2025_10_13 | SAE des activités |

#### Module Formation
| Migration | Date | Description |
|-----------|------|-------------|
| `create_cours_table` | 2025_09_07 | Cours |
| `create_ressource_cours_table` | 2025_09_07 | Ressources de cours |

#### Module Blog
| Migration | Date | Description |
|-----------|------|-------------|
| `create_post_categories_table` | 2025_09_18 | Catégories d'articles |
| `create_posts_table` | 2025_09_18 | Articles |
| `create_tags_table` | 2025_10_13 | Tags |
| `create_post_tag` | 2025_10_13 | Table de liaison posts-tags |

#### Module Coaching Secondaire
| Migration | Date | Description |
|-----------|------|-------------|
| `create_sae_user_table` | 2026_02_19 | SAEs secondaires |
| `create_demande_coaches_table` | 2026_02_23 | Demandes de coachs |
| `add_cascade_delete_to_sae_id_in_users_table` | 2026_02_24 | Cascade suppression |
| `make_sae_id_nullable_in_users_table` | 2026_03_21 | SAE optionnelle users |

#### Module Évaluation
| Migration | Date | Description |
|-----------|------|-------------|
| `create_notations_table` | 2025_10_03 | Notations |

#### Système
| Migration | Date | Description |
|-----------|------|-------------|
| `create_cache_table` | 0001_01_01 | Cache Laravel |
| `create_jobs_table` | 0001_01_01 | Jobs queue |
| `create_notifications_table` | 2025_08_17 | Notifications |

---

## Glossaire

| Terme | Définition |
|-------|-----------|
| **SAE** | Structure d'Accompagnement à l'Entrepreneuriat. Organisme qui accompagne les entrepreneurs (incubateurs, pépinières, etc.) |
| **Entrepreneur** | Porteur de projet en cours d'accompagnement |
| **Coach** | Mentor qui accompagne un ou plusieurs entrepreneurs |
| **Responsable** | Gestionnaire d'une SAE |
| **Livrable** | Document soumis par l'entrepreneur pour évaluation (Business Plan, Pitch Deck, etc.) |
| **ODD** | Objectifs de Développement Durable (ONU). 17 objectifs mondiaux pour un développement durable |
| **Préincubation** | Première phase d'accompagnement (idéation, validation du concept) |
| **Incubation** | Phase de développement du projet (prototype, premiers clients) |
| **Accélération** | Phase de croissance (scaling, levée de fonds) |
| **Financement** | Phase finale (recherche de financement, expansion) |
| **Accompagnement Actif** | Accompagnement en cours entre un entrepreneur et une SAE |
| **Programme d'Accompagnement** | Programme structuré proposé par une SAE avec dates et formulaire d'adhésion |
| **Coach Secondaire** | Coach appartenant à une SAE mais pouvant intervenir dans une autre SAE |
| **Formulaire Dynamique** | Formulaire configurable par les SAE pour collecter des données spécifiques |
| **Soft Delete** | Suppression logique (colonne `deleted_at`) au lieu de suppression physique |
| **Cascade Delete** | Suppression automatique des données enfants lors de la suppression d'un parent |
| **Factory** | Classe Laravel pour générer des données de test |
| **Seeder** | Classe Laravel pour peupler la base de données |
| **Policy** | Classe Laravel définissant les autorisations d'accès aux ressources |
| **Filament** | Framework d'administration Laravel utilisé pour les panels |
| **Panel** | Interface d'administration dédiée à un type d'utilisateur (Admin, SAE, Coach, Entrepreneur) |

---

## Changelog

### Version 2.0 - 30 Mars 2026

**Ajouté :**
- ✅ Diagrammes ERD avec Mermaid.js
- ✅ Exemples de données (SQL INSERT)
- ✅ Requêtes SQL courantes par module
- ✅ Matrice de sécurité et permissions
- ✅ Règles métier détaillées (20+ règles)
- ✅ Contraintes et validations applicatives
- ✅ Index de performance et recommandations
- ✅ Flux de données (flowcharts)
- ✅ Procédures de maintenance
- ✅ Intégrations et API externes
- ✅ Références codebase (Factories, Seeders, Policies)
- ✅ Historique des migrations par module
- ✅ Glossaire complet (20+ termes)
- ✅ Changelog de la documentation

**Modifié :**
- Restructuration complète de la documentation
- Ajout de 13 nouvelles sections
- Amélioration de la navigation avec table des matières étendue

---

### Version 1.0 - 30 Mars 2026

**Ajouté :**
- Documentation initiale de la base de données
- 12 modules documentés
- Schémas de tables complets
- Relations Eloquent
- Contraintes de clés étrangères

---

## Annexes

### A. Scripts SQL Utiles

```sql
-- Vérifier l'intégrité des foreign keys
SELECT 
    TABLE_NAME, 
    COLUMN_NAME, 
    CONSTRAINT_NAME, 
    REFERENCED_TABLE_NAME, 
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE REFERENCED_TABLE_SCHEMA = 'entreprenariat_iyba'
AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Liste des tables avec leur nombre de lignes
SELECT 
    TABLE_NAME, 
    TABLE_ROWS 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'entreprenariat_iyba'
ORDER BY TABLE_ROWS DESC;

-- Index par table
SELECT 
    TABLE_NAME, 
    INDEX_NAME, 
    GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) as COLUMNS,
    NON_UNIQUE,
    INDEX_TYPE
FROM INFORMATION_SCHEMA.STATISTICS
WHERE TABLE_SCHEMA = 'entreprenariat_iyba'
GROUP BY TABLE_NAME, INDEX_NAME;
```

### B. Checklist de Validation

Avant chaque déploiement :

- [ ] Toutes les migrations s'exécutent sans erreur
- [ ] Les foreign keys sont intactes
- [ ] Les indexes sont présents
- [ ] Les seeders fonctionnent
- [ ] Les policies sont à jour
- [ ] La documentation est synchronisée

---

**Fin de la documentation**

*Dernière révision : 30 Mars 2026*  
*Prochaine révision prévue : 30 Avril 2026*
