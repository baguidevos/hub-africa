
# Documentation de la Base de Données

Ce document fourni une vue d'ensemble de la structure de la base de données de l'application.

## Table des matières
- [Modèles Eloquent](#modeles-eloquent)
- [Schéma de la base de données](#schema-de-la-base-de-donnees)

## Modèles Eloquent

### User
Le modèle `User` représente les utilisateurs de l'application qui ne sont pas des entrepreneurs. Il peut s'agir d'administrateurs, de responsables de SAE ou de coachs.

- **Table:** `users`
- **Relations:**
    - `typeUser`: Un utilisateur a un seul type d'utilisateur (`Admin`, `Responsable`, `Coach`).
    - `sae`: Un utilisateur peut être rattaché à une SAE.
    - `projets`: Un coach peut être assigné à plusieurs projets.

### Entrepreneur
Le modèle `Entrepreneur` représente les utilisateurs qui sont des entrepreneurs.

- **Table:** `entrepreneurs`
- **Relations:**
    - `demandesAccompagnement`: Un entrepreneur peut avoir plusieurs demandes d'accompagnement.
    - `accompagnementsActifs`: Un entrepreneur peut avoir plusieurs accompagnements actifs.
    - `projet`: Un entrepreneur a un seul projet.
    - `saes`: Un entrepreneur peut être rattaché à plusieurs SAEs.

### Projet
Le modèle `Projet` représente un projet d'un entrepreneur.

- **Table:** `projets`
- **Relations:**
    - `entrepreneur`: Un projet appartient à un seul entrepreneur.
    - `users`: Un projet peut avoir plusieurs coachs.
    - `livrables`: Un projet peut avoir plusieurs livrables.
    - `saes`: Un projet peut être rattaché à plusieurs SAEs.
    - `programmeAccompagnements`: Un projet peut être associé à plusieurs programmes d'accompagnement.

### Sae
Le modèle `Sae` représente une Structure d'Accompagnement à l'Entrepreneuriat (SAE).

- **Table:** `saes`
- **Relations:**
    - `typeSaes`: Une SAE peut avoir plusieurs types.
    - `users`: Une SAE a plusieurs utilisateurs (responsables, coachs).
    - `entrepreneurs`: Une SAE a plusieurs entrepreneurs.
    - `programmeAccompagnements`: Une SAE a plusieurs programmes d'accompagnement.
    - `projets`: Une SAE peut être rattachée à plusieurs projets.
    - `evenements`: Une SAE peut organiser plusieurs événements.
    - `posts`: Une SAE peut publier plusieurs articles.
    - `cours`: Une SAE peut proposer plusieurs cours.

### DemandeAccompagnement
Le modèle `DemandeAccompagnement` représente une demande d'accompagnement faite par un entrepreneur.

- **Table:** `demande_accompagnements`
- **Relations:**
    - `entrepreneur`: Une demande d'accompagnement appartient à un seul entrepreneur.
    - `sae`: Une demande d'accompagnement est adressée à une seule SAE.
    - `programmeAccompagnement`: Une demande d'accompagnement concerne un seul programme d'accompagnement.
    - `notation`: Une demande d'accompagnement peut avoir une notation.

### AccompagnementActif
Le modèle `AccompagnementActif` représente un accompagnement en cours pour un entrepreneur.

- **Table:** `accompagnement_actifs`
- **Relations:**
    - `entrepreneur`: Un accompagnement actif concerne un seul entrepreneur.
    - `sae`: Un accompagnement actif est fourni par une seule SAE.
    - `programmeAccompagnement`: Un accompagnement actif suit un seul programme d'accompagnement.

### Cour
Le modèle `Cour` représente un cours en ligne.

- **Table:** `cours`
- **Relations:**
    - `ressources`: Un cours peut avoir plusieurs ressources.
    - `sae`: Un cours est proposé par une seule SAE.

### Post
Le modèle `Post` représente un article de blog.

- **Table:** `posts`
- **Relations:**
    - `user`: Un article est rédigé par un utilisateur.
    - `sae`: Un article peut être associé à une SAE.
    - `category`: Un article appartient à une seule catégorie.
    - `tags`: Un article peut avoir plusieurs tags.

### Evenement
Le modèle `Evenement` représente un événement organisé par une SAE.

- **Table:** `evenements`
- **Relations:**
    - `sae`: Un événement est organisé par une seule SAE.
    - `participants`: Un événement a plusieurs participants.
    - `activites`: Un événement peut comporter plusieurs activités.

## Schéma de la base de données

### `admins`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `nom` | `varchar(255)` |  |
| `prenom` | `varchar(255)` |  |
| `email` | `varchar(255)`, `unique` |  |
| `indicatif` | `varchar(255)` | `+228` |
| `telephone` | `varchar(255)`, `nullable`, `index` |  |
| `role` | `varchar(255)`, `nullable`, `index` |  |
| `is_active` | `tinyint(1)` | `1` |
| `statut_approbation` | `tinyint(1)`, `index` | `0` |
| `email_verified_at` | `timestamp`, `nullable` |  |
| `password` | `varchar(255)` |  |
| `remember_token` | `varchar(100)`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `users`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `type_user_id` | `bigint`, `unsigned` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `name` | `varchar(255)`, `index` |  |
| `prenom` | `varchar(255)`, `nullable`, `index` |  |
| `email` | `varchar(255)`, `unique` |  |
| `telephone` | `varchar(255)`, `nullable`, `index` |  |
| `genre` | `varchar(255)`, `nullable` |  |
| `is_active` | `tinyint(1)`, `index` | `1` |
| `statut_approbation` | `tinyint(1)`, `index` | `0` |
| `profession` | `varchar(255)`, `nullable` |  |
| `nationalite` | `varchar(255)`, `nullable` |  |
| `adresse` | `varchar(255)`, `nullable` |  |
| `pays_residence` | `varchar(255)`, `nullable` |  |
| `conditions_utilisation` | `tinyint(1)` | `0` |
| `email_verified_at` | `timestamp`, `nullable` |  |
| `password` | `varchar(255)` |  |
| `remember_token` | `varchar(100)`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `entrepreneurs`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned`, `nullable` |  |
| `nom` | `varchar(255)` |  |
| `prenom` | `varchar(255)` |  |
| `email` | `varchar(255)` |  |
| `password` | `varchar(255)` |  |
| `email_verified_at` | `timestamp`, `nullable` |  |
| `genre` | `varchar(255)` |  |
| `telephone` | `varchar(255)`, `nullable` |  |
| `profession` | `varchar(255)` |  |
| `nationalite` | `varchar(255)` |  |
| `adresse` | `varchar(255)` |  |
| `pays_residence` | `varchar(255)` |  |
| `statut_professionnel` | `varchar(255)`, `nullable` |  |
| `niveau_etude` | `varchar(255)`, `nullable` |  |
| `domaine_etude` | `varchar(255)`, `nullable` |  |
| `passions` | `text`, `nullable` |  |
| `realisations_personnelles` | `longtext`, `nullable` |  |
| `motivation_projet` | `longtext`, `nullable` |  |
| `plus_grande_faiblesse` | `text`, `nullable` |  |
| `remember_token` | `varchar(100)`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `projets`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `nom_du_projet` | `varchar(255)`, `nullable` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `logo` | `text`, `nullable` |  |
| `affiche` | `text`, `nullable` |  |
| `problematique` | `text`, `nullable` |  |
| `presentation_produit_service` | `longtext`, `nullable` |  |
| `segments_clients` | `longtext`, `nullable` |  |
| `proposition_valeur` | `longtext`, `nullable` |  |
| `domaine_projet` | `varchar(255)`, `nullable` |  |
| `odd` | `varchar(255)`, `nullable` |  |
| `resume_projet` | `longtext`, `nullable` |  |
| `pitch_projet` | `longtext`, `nullable` |  |
| `etape_actuelle` | `varchar(255)`, `nullable` |  |
| `niveau_accompagnement` | `varchar(255)`, `nullable` |  |
| `prochaines_etapes` | `longtext`, `nullable` |  |
| `a_leve_des_fonds` | `tinyint(1)` | `0` |
| `montant_levee_fonds` | `decimal(15,2)` | `0.00` |
| `montant_investi` | `decimal(15,2)`, `nullable` |  |
| `ce_que_vous_avez_realise` | `longtext`, `nullable` |  |
| `blocages` | `longtext`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `saes`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `nom_sae` | `varchar(255)` |  |
| `nom_universite` | `varchar(255)`, `nullable` | `Aucune` |
| `email_sae` | `varchar(255)` |  |
| `logo` | `varchar(255)` |  |
| `vision` | `text` |  |
| `mission` | `text` |  |
| `objectifs` | `text` |  |
| `services` | `longtext` |  |
| `description` | `longtext` |  |
| `deleted_at` | `timestamp`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `demande_accompagnements`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `programme_accompagnement_id` | `bigint`, `unsigned` |  |
| `statut_demande` | `varchar(255)` | `en_attente` |
| `date_demande` | `date` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `accompagnement_actifs`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `programme_accompagnement_id` | `bigint`, `unsigned` |  |
| `date_debut` | `timestamp` |  |
| `date_fin_prevue` | `timestamp`, `nullable` |  |
| `date_fin_reelle` | `timestamp`, `nullable` |  |
| `statut` | `varchar(255)` | `en_cours` |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `cours`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `nom_du_cours` | `varchar(255)` |  |
| `lien_video` | `varchar(255)`, `nullable` |  |
| `resume_du_cours` | `longtext` |  |
| `est_public` | `tinyint(1)` |  |
| `etape_accompagnement` | `varchar(255)` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `posts`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `user_id` | `bigint`, `unsigned` |  |
| `post_category_id` | `bigint`, `unsigned` |  |
| `title` | `varchar(255)` |  |
| `slug` | `varchar(255)`, `unique` |  |
| `content` | `longtext` |  |
| `thumbnail` | `varchar(255)`, `nullable` |  |
| `status` | `varchar(255)` | `brouillon` |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `evenements`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `titre` | `varchar(255)` |  |
| `description` | `longtext`, `nullable` |  |
| `date_debut` | `datetime` |  |
| `date_fin` | `datetime` |  |
| `lieu` | `varchar(255)` |  |
| `statut` | `varchar(255)` | `brouillon` |
| `max_participants` | `int`, `unsigned`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `type_users`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `libelle` | `varchar(255)` |  |
| `description` | `longtext`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `type_saes`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `libelle` | `varchar(255)` |  |
| `description` | `longtext` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `forms`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `user_id` | `bigint`, `unsigned` |  |
| `uuid` | `char(36)`, `unique`, `index` |  |
| `title` | `varchar(255)` |  |
| `description` | `text`, `nullable` |  |
| `image` | `text`, `nullable` |  |
| `fichiers` | `json`, `nullable` |  |
| `corps_formulaire` | `json`, `nullable` | Définition de tous les champs en JSON |
| `settings` | `json`, `nullable` | Paramètres du formulaire |
| `theme` | `json`, `nullable` | Personnalisation visuelle |
| `is_active` | `tinyint(1)` | `1` |
| `allow_multiple_responses` | `tinyint(1)` | `1` |
| `collect_email` | `tinyint(1)` | `0` |
| `require_login` | `tinyint(1)` | `0` |
| `closes_at` | `datetime`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `programme_accompagnements`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `nom_du_programme` | `varchar(255)`, `nullable` |  |
| `description_du_programme` | `varchar(255)`, `nullable` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `form_id` | `bigint`, `unsigned` |  |
| `date_debut` | `date` |  |
| `date_fin` | `date` |  |
| `debut_inscription` | `date`, `nullable` |  |
| `fin_inscription` | `date`, `nullable` |  |
| `etat_de_fermeture` | `tinyint(1)` | `0` |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `post_categories`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `name` | `varchar(255)` |  |
| `slug` | `varchar(255)`, `unique` |  |
| `description` | `text`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `tags`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `user_id` | `bigint`, `unsigned` |  |
| `libelle` | `varchar(255)`, `index` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `business_plans`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `projet_id` | `bigint`, `unsigned` |  |
| `num_enregistrement` | `varchar(255)`, `nullable` |  |
| `date_debut_activite` | `date`, `nullable` |  |
| `annee_demarrage` | `year`, `nullable` |  |
| `ca_mensuel` | `decimal(15,0)`, `nullable` |  |
| `ca_annuel` | `decimal(15,0)`, `nullable` |  |
| `ca_annee_passee` | `decimal(15,0)`, `nullable` |  |
| `ca_annuel_passe` | `decimal(15,0)`, `nullable` |  |
| `depenses_mensuelles` | `decimal(15,0)`, `nullable` |  |
| `benefices_net_moyen` | `decimal(15,0)`, `nullable` |  |
| `produits_services` | `longtext`, `nullable` |  |
| `activites_cles` | `longtext`, `nullable` |  |
| `besoin_ressources` | `longtext`, `nullable` |  |
| `partenaires_cles` | `longtext`, `nullable` |  |
| `structure_couts` | `longtext`, `nullable` |  |
| `sources_revenus` | `longtext`, `nullable` |  |
| `strategie_marketing` | `longtext`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `documents_saes`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `user_id` | `bigint`, `unsigned`, `nullable` |  |
| `type_document_sae_id` | `bigint`, `unsigned` |  |
| `titre_document` | `varchar(255)` |  |
| `chemin_document` | `varchar(255)` |  |
| `text_du_lien` | `varchar(255)`, `nullable` |  |
| `lien_drive` | `longtext`, `nullable` |  |
| `est_public` | `tinyint(1)` | `0` |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `type_document_saes`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `libelle` | `varchar(255)` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `livrable_projets`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `projet_id` | `bigint`, `unsigned` |  |
| `type_livrable_entrepreneur_id` | `bigint`, `unsigned` |  |
| `titre_livrable` | `varchar(255)` |  |
| `chemin_livrable` | `varchar(255)` |  |
| `text_du_lien` | `varchar(255)`, `nullable` |  |
| `lien_drive` | `longtext`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `type_livrable_entrepreneurs`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `sae_id` | `bigint`, `unsigned` |  |
| `libelle` | `varchar(255)` |  |
| `est_obligatoire` | `tinyint(1)` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |

### `ressource_cours`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `cour_id` | `bigint`, `unsigned` |  |
| `chemin_de_la_ressource` | `varchar(255)`, `nullable` |  |
| `lien_drive_de_la_ressource` | `varchar(255)`, `nullable` |  |
| `type_de_la_ressource` | `varchar(255)`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `participants`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `evenement_id` | `bigint`, `unsigned` |  |
| `nom` | `varchar(255)` |  |
| `prenom` | `varchar(255)` |  |
| `email` | `varchar(255)` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `activites`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `evenement_id` | `bigint`, `unsigned` |  |
| `titre` | `varchar(255)` |  |
| `description` | `text`, `nullable` |  |
| `date_debut` | `datetime` |  |
| `date_fin` | `datetime`, `nullable` |  |
| `lieu` | `varchar(255)`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `form_responses`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `uuid` | `char(36)`, `unique`, `index` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `form_id` | `bigint`, `unsigned` |  |
| `responses_data` | `json` | Toutes les réponses en JSON |
| `metadata` | `json`, `nullable` | Métadonnées de soumission |
| `respondent_email` | `varchar(255)`, `nullable`, `index` |  |
| `respondent_name` | `varchar(255)`, `nullable` |  |
| `ip_address` | `varchar(45)`, `nullable` |  |
| `user_agent` | `text`, `nullable` |  |
| `completion_time` | `int`, `nullable` | Temps en secondes |
| `is_complete` | `tinyint(1)` | `1` |
| `submitted_at` | `timestamp` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `notations`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `demande_accompagnement_id` | `bigint`, `unsigned` |  |
| `score` | `tinyint` |  |
| `feedback` | `longtext`, `nullable` |  |
| `observations` | `longtext`, `nullable` |  |
| `actions_correctives` | `longtext`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `sae_type_sae`
| Colonne | Type | Description |
| --- | --- | --- |
| `sae_id` | `bigint`, `unsigned` |  |
| `type_sae_id` | `bigint`, `unsigned` |  |

### `projet_programme`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `projet_id` | `bigint`, `unsigned` |  |
| `programme_accompagnement_id` | `bigint`, `unsigned` |  |
| `rejoint_le` | `date`, `nullable` |  |
| `sorti_le` | `date`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `sae_entrepreneur`
| Colonne | Type | Description |
| --- | --- | --- |
| `sae_id` | `bigint`, `unsigned` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `rejoint_le` | `date`, `nullable` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `projet_sae`
| Colonne | Type | Description |
| --- | --- | --- |
| `sae_id` | `bigint`, `unsigned` |  |
| `projet_id` | `bigint`, `unsigned` |  |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |

### `projet_user`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `user_id` | `bigint`, `unsigned` |  |
| `projet_id` | `bigint`, `unsigned` |  |

### `post_tag`
| Colonne | Type | Description |
| --- | --- | --- |
| `post_id` | `bigint`, `unsigned` |  |
| `tag_id` | `bigint`, `unsigned` |  |

### `reponse_prog_accomp`
| Colonne | Type | Description |
| --- | --- | --- |
| `id` | `bigint`, `unsigned`, `auto-increment`, `primary key` |  |
| `programme_accompagnement_id` | `bigint`, `unsigned` |  |
| `entrepreneur_id` | `bigint`, `unsigned` |  |
| `reponses` | `json` |  |
| `statut_validation` | `tinyint(1)` | `0` |
| `statut_archivage` | `tinyint(1)` | `0` |
| `created_at` | `timestamp`, `nullable` |  |
| `updated_at` | `timestamp`, `nullable` |  |
| `deleted_at` | `timestamp`, `nullable` |  |
