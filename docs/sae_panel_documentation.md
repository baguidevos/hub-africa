# Documentation du Panel SAE

Ce document décrit le fonctionnement et l'utilisation du panel SAE, destiné aux responsables de Structures d'Accompagnement à l'Entrepreneuriat (SAE).

## Accès

L'accès à ce panel est réservé aux utilisateurs authentifiés ayant le rôle de `Responsable`. L'authentification est gérée par le guard `web` et le modèle `User`.

## Tableau de Bord

Le tableau de bord principal (`DashBoardSae`) présente une vue d'ensemble de l'activité de la SAE. Il inclut des filtres par date pour affiner les données affichées dans les widgets.

### Widgets

- **SAEStatsOverview**: Affiche des statistiques clés sur la SAE.
- **RecentEntrepreneursTable**: Affiche un tableau des derniers entrepreneurs inscrits.
- **ProjetsSecteurChart**: Un graphique représentant la répartition des projets par secteur.
- **EntrepreneursEvolutionChart**: Un graphique montrant l'évolution du nombre d'entrepreneurs.

## Structure de la Navigation

Le panel est organisé en plusieurs groupes de navigation et clusters.

### Rédactions

Ce groupe de navigation est dédié à la gestion du contenu éditorial.

- **Blog**: Gérer les articles du blog.
    - **Posts**: Créer, modifier et supprimer des articles.
    - **Catégories**: Gérer les catégories d'articles.
    - **Tags**: Gérer les tags associés aux articles.
- **Evenement**: Gérer les événements.
    - **Evenements**: Créer et gérer les événements.
    - **Activités**: Ajouter des activités aux événements.
    - **Participants**: Gérer les participants aux événements.

### Profile

Ce groupe de navigation permet au responsable de gérer son profil.

- **Compte**: Mettre à jour les informations du compte.
- **Mot de passe**: Changer le mot de passe.
- **Autres infos**: Gérer les informations supplémentaires du profil.

### Structure

Ce groupe de navigation permet de gérer les informations de la SAE.

- **Ma Structure**: Gérer les informations de la SAE.
    - **SaeInformations**: Mettre à jour les détails de la SAE (nom, logo, description, etc.).

---

## Ressources Principales

### Cours

- **Description**: Gérer les cours de formation pour les entrepreneurs.

#### Tableau Principal

- **Colonnes affichées**:
    - `nom_du_cours`
    - `resume_du_cours` (extrait)
    - `lien_video` (miniature de la vidéo)
    - `est_public` (icône)
    - `etape_accompagnement`
    - `ressources_count` (nombre de ressources)

- **Actions sur les enregistrements**:
    - `Modifier`: Ouvre le formulaire de modification.
    - `Supprimer`: Supprime le cours.
    - `Voir`: Affiche les détails du cours.

#### Vue détaillée (Infolist)

La vue détaillée d'un cours est organisée en plusieurs sections :

- **Infos générales**: Nom du cours, étape d'accompagnement.
- **Les ressources**: Liste des ressources du cours.
- **Contenu vidéo et texte**: Lecteur vidéo et résumé du cours.

#### Formulaire de Création/Modification

- **Champs disponibles**:
    - `nom_du_cours`
    - `etape_accompagnement`
    - `lien_video`
    - `resume_du_cours` (éditeur de texte riche)
    - `est_public` (case à cocher)
    - `ressources` (répéteur pour ajouter des fichiers ou des liens drive)

### Demandes d'Accompagnement

- **Description**: Gérer les demandes d'accompagnement soumises par les entrepreneurs.

#### Tableau Principal

- **Colonnes affichées**:
    - `entrepreneur.nom`
    - `programmeAccompagnement.nom_du_programme`
    - `commentaire` (demande)
    - `statut_demande` (badge)

- **Filtres disponibles**:
    - `Trashed`: Permet d'afficher les demandes supprimées.

- **Actions sur les enregistrements**:
    - `Refuser / Accepter`: Ouvre une modale pour accepter ou refuser une demande, donner une note, et fournir un feedback.
    - `Lire la demande`: Ouvre un panneau latéral avec les détails de la demande.

#### Vue détaillée (Infolist)

- **Champs affichés**:
    - `entrepreneur.id`
    - `programmeAccompagnement.id`
    - `statut_acceptation` (icône)

#### Formulaire de Création/Modification

- **Champs disponibles**:
    - `entrepreneur_id`
    - `programme_accompagnement_id`
    - `statut_acceptation` (case à cocher)
    - `commentaire`

### Entrepreneurs

- **Description**: Gérer les profils des entrepreneurs liés à la SAE.

#### Tableau Principal

- **Colonnes affichées**:
    - `S.A.E.`: Nom et logo de la SAE.
    - `Informations Personnelles`: Nom, prénom, genre, téléphone, et d'autres informations personnelles qui peuvent être affichées.
    - `Projet`: Nom du projet, niveau d'accompagnement, et logo du projet.

- **Regroupement**: Le tableau est regroupé par défaut par `sae.nom_sae`.

- **Filtres disponibles**:
    - `Trashed`: Permet d'afficher les entrepreneurs supprimés.

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails de l'entrepreneur.
    - `Modifier`: Ouvre le formulaire de modification.

#### Vue détaillée (Infolist)

La vue détaillée d'un entrepreneur est organisée en plusieurs sections :

- **Informations Personnelles**: Nom, prénom, email, téléphone, genre, nationalité, adresse, pays de résidence.
- **Statut de Vérification**: Statut de vérification de l'email.
- **Profil Professionnel**: Profession, statut professionnel, niveau d'étude, domaine d'étude.
- **Profil Personnel**: Passions, réalisations personnelles, motivation pour le projet, plus grande faiblesse.
- **Informations de Provenance**: SAE de provenance et université.

#### Formulaire de Création/Modification

- **Champs disponibles**:
    - **Informations de connexion**: `Nom`, `Prénom`, `Email`, `Mot de passe`, `SAE de provenance`.
    - **Informations personnelles supplémentaires**: `Genre`, `Téléphone`, `Profession`, `Nationalité`, `Adresse`, `Pays de résidence`.
    - **Informations supplémentaire**: `Niveau d'étude`, `Statut professionnel`, `Domaine d'étude`, `Passions`, `Réalisations personnelles`, `Motivation pour le projet`, `Plus grande faiblesse`.

### Projets

- **Description**: Gérer les projets des entrepreneurs liés à la SAE.

#### Tableau Principal

Le tableau principal des projets est affiché sous forme de grille.

- **Vue**: Utilise une vue personnalisée `filament.resources.projet_table_vue` pour afficher chaque projet.

- **Filtres disponibles**:
    - `Trashed`: Permet d'afficher les projets supprimés.

- **Actions sur les enregistrements**:
    - `Attribuer un coach`: Ouvre une modale pour assigner un coach au projet.
    - `Joindre un livrable`: Ouvre une modale pour uploader un livrable pour le projet.
    - `Modifier`, `Supprimer`, `Voir`, `Restaurer`, `Forcer la suppression`.

#### Vue détaillée (Infolist)

La vue détaillée d'un projet utilise une vue personnalisée `components.vue-projet-entrepreneur` pour afficher les informations du projet.

#### Formulaire de Création/Modification

- **Champs disponibles**:
    - `entrepreneur_id`
    - `logo`, `affiche` (upload de fichiers)
    - `problematique`, `presentation_produit_service`, `segments_clients`, `proposition_valeur`, `domaine_projet`, `odd`, `resume_projet`, `pitch_projet`, `etape_actuelle`, `prochaines_etapes`, `ce_que_vous_avez_realise`, `blocages` (champs de texte)
    - `a_leve_des_fonds` (case à cocher)
    - `montant_levee_fonds`, `montant_investi` (champs numériques)