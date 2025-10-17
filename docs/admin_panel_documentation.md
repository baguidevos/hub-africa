# Documentation du Panel Admin

Ce document décrit le fonctionnement et l'utilisation du panel d'administration de l'application.

## Accès au Panel Admin

L'accès au panel admin est réservé aux utilisateurs authentifiés via le guard `admin`. Les utilisateurs de ce panel sont gérés par le modèle `Admin`.

## Structure de la Navigation

Le panel admin est organisé en plusieurs groupes de navigation, chacun regroupant des fonctionnalités spécifiques.

- **[SAES](#saes)**: Gestion des Structures d'Accompagnement à l'Entrepreneuriat (SAE).
- **[ENTREPRENEUR](#entrepreneur)**: Gestion des entrepreneurs et de leurs projets.
- **[FORMATIONS](#formations)**: Gestion des cours et des ressources de formation.
- **[PARAMÈTRES](#parametres)**: Gestion des utilisateurs et des administrateurs.

---

## <a name="saes"></a>SAES

Ce groupe de navigation permet de gérer tout ce qui est en rapport avec les SAEs.

### Programmes d'Accompagnement

- **Description**: Gérer les programmes d'accompagnement proposés par les SAEs.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des programmes d'accompagnement offre une vue d'ensemble avec des fonctionnalités de recherche, de tri et de filtrage.

- **Colonnes affichées**:
    - `Nom du programme`, `SAE`, `Formulaire`, `Nombre de projets`
    - `Date début`, `Date fin`, `Debut inscription`, `Fin inscription`
    - `Fermé` (icône)

- **Filtres disponibles**:
    - `SAE`
    - `État de fermeture`

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails du programme.
    - `Modifier`: Ouvre le formulaire de modification.
    - `Supprimer`: Supprime le programme.

#### Vue détaillée (Infolist)

La vue détaillée d'un programme d'accompagnement est organisée en plusieurs sections :

- **Informations générales**: Nom du programme, description.
- **Relations**: SAE, formulaire.
- **Dates**: Date de début, date de fin, début des inscriptions, fin des inscriptions.
- **État et métadonnées**: Programme fermé, date de création, date de modification.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'un programme d'accompagnement contient les champs suivants :

- **Informations générales**: `Nom du programme`, `Description du programme`.
- **Relations**: `SAE`, `Formulaire`.
- **Dates**: `Date de début`, `Date de fin`, `Début des inscriptions`, `Fin des inscriptions`.
- **État**: `Programme fermé`.


### Demandes d'Accompagnement

- **Description**: Gérer les demandes d'accompagnement soumises par les entrepreneurs.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des demandes d'accompagnement offre une vue d'ensemble avec des fonctionnalités de recherche, de tri et de filtrage.

- **Colonnes affichées**:
    - `Entrepreneur`, `Programme`, `SAE`
    - `Statut` (modifiable directement depuis le tableau)
    - `Date demande`

- **Filtres disponibles**:
    - `Statut`
    - `SAE`
    - `Trashed`: Permet d'afficher les demandes supprimées.

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails de la demande.
    - `Modifier`: Ouvre le formulaire de modification.

#### Vue détaillée (Infolist)

La vue détaillée d'une demande d'accompagnement est organisée en plusieurs sections :

- **Informations de la demande**: Entrepreneur, programme d'accompagnement, SAE, statut de la demande, date de la demande.
- **Métadonnées**: Date de création et de modification.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'une demande d'accompagnement contient les champs suivants :

- **Relations**: `SAE`, `Entrepreneur`, `Programme d'accompagnement`.
- **Informations de la demande**: `Statut de la demande`, `Date de demande`.


### SAEs

- **Description**: Gérer les Structures d'Accompagnement à l'Entrepreneuriat (SAE).
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des SAEs offre une vue d'ensemble avec des fonctionnalités de recherche.

- **Colonnes affichées**:
    - `nom_sae`
    - `nom_universite`
    - `email_sae`
    - `logo`

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails de la SAE.
    - `Modifier`: Ouvre le formulaire de modification.
    - `Supprimer`: Supprime la SAE.

#### Vue détaillée (Infolist)

La vue détaillée d'une SAE est organisée en plusieurs sections :

- **Identification**: Nom de la SAE, université partenaire, email de contact.
- **Logo**: Affiche le logo de la SAE.
- **Vision et Mission**: Vision, mission et objectifs de la SAE.
- **Services et Description**: Services proposés et description détaillée de la SAE.
- **Entrepreneurs Associés**: Nombre d'entrepreneurs et liste des entrepreneurs récents.
- **Statistiques**: Projets actifs, entrepreneurs avec financement, montant total levé par les entrepreneurs.
- **Informations Système**: Date de création et de modification.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'une SAE contient les champs suivants :

- `nom_sae`
- `nom_universite`
- `email`
- `logo`
- `vision`
- `mission`
- `objectifs`
- `services`
- `description`


---

## <a name="entrepreneur"></a>ENTREPRENEUR

Ce groupe de navigation est dédié à la gestion des entrepreneurs et de leurs projets.

### Entrepreneurs

- **Description**: Gérer les profils des entrepreneurs.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des entrepreneurs offre une vue d'ensemble avec des fonctionnalités de recherche et de regroupement.

- **Colonnes affichées**:
    - `S.A.E.`: Nom et logo de la SAE.
    - `Informations Personnelles`: Nom, prénom, genre, téléphone, et d'autres informations personnelles qui peuvent être affichées.
    - `Projet`: Nom du projet, niveau d'accompagnement, et logo du projet.

- **Regroupement**: Le tableau est regroupé par défaut par `sae.nom_sae`.

- **Filtres disponibles**:
    - `Trashed`: Permet d'afficher les entrepreneurs supprimés (soft delete).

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

Le formulaire de création et de modification d'un entrepreneur contient les champs suivants :

- **Informations de connexion**: `Nom`, `Prénom`, `Email`, `Mot de passe`, `SAE de provenance`.
- **Informations personnelles supplémentaires**: `Genre`, `Téléphone`, `Profession`, `Nationalité`, `Adresse`, `Pays de résidence`.
- **Informations supplémentaire**: `Niveau d'étude`, `Statut professionnel`, `Domaine d'étude`, `Passions`, `Réalisations personnelles`, `Motivation pour le projet`, `Plus grande faiblesse`.


### Projets

- **Description**: Gérer les projets des entrepreneurs.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des projets offre une vue d'ensemble avec des fonctionnalités de recherche, de tri, de filtrage et de regroupement.

- **Colonnes affichées**:
    - `Entrepreneur`, `Nom du projet`, `Domaine`, `Étape`, `Accompagnement`, `ODD`
    - `Financé` (icône)
    - `Montant levé`, `Montant investi`
    - D'autres colonnes comme `Profession de l'entrepreneur`, `Créé le`, `Mis à jour le`, `Supprimé le` sont disponibles.

- **Regroupement**: Le tableau peut être regroupé par `Domaine`, `Étape actuelle`, `Niveau d'accompagnement`, `Financement`, `Profession de l'entrepreneur`.

- **Filtres disponibles**:
    - `Trashed`: Permet d'afficher les projets supprimés.
    - `Statut de financement`
    - `Montant levé` (par intervalle)
    - `Profession de l'entrepreneur`

- **Actions sur les enregistrements**:
    - `Voir livrables`: Redirige vers la page des livrables du projet.
    - `Voir`: Affiche les détails du projet.
    - `Modifier`: Ouvre le formulaire de modification.

#### Vue détaillée (Infolist)

La vue détaillée d'un projet est organisée en plusieurs sections :

- **Informations Générales**: Nom du projet, domaine, ODD, étape actuelle, niveau d'accompagnement.
- **Visuels**: Logo et affiche du projet.
- **Entrepreneur**: Informations sur le porteur du projet.
- **Description du Projet**: Problématique, présentation du produit/service, proposition de valeur, segments de clients.
- **Résumé et Pitch**: Résumé et pitch du projet.
- **Financement**: Statut de levée de fonds, montant levé, montant investi.
- **Progression et Défis**: Réalisations, prochaines étapes, blocages.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'un projet contient les sections suivantes :

- **Le logo et l'affiche de votre projet**: `Nom du projet`, `Logo`, `Affiche`.
- **Les détails de votre projet, soyez précis et concis**: `Domaine du projet`, `ODD`, `Étape actuelle`, `Problématique`, `Présentation du produit/service`, `Segments de clients`, `Proposition de valeur`, `Résumé du projet`, `Pitch du projet`, `Prochaines étapes`, `Ce que vous avez réalisé`, `Blocages`.
- **Finances**: `A levé des fonds`, `Montant levée de fonds`, `Montant investi`.


---

## <a name="formations"></a>FORMATIONS

Ce groupe de navigation est utilisé pour gérer le contenu des formations.

### Cours

- **Description**: Gérer les cours disponibles sur la plateforme.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des cours offre une vue d'ensemble.

- **Colonnes affichées**:
    - `nom_du_cours`, `resume_du_cours` (limité à 10 caractères)
    - `lien_video` (affiche une miniature de la vidéo)
    - `est_public` (icône)
    - `etape_accompagnement`
    - `ressources_count` (nombre de ressources)

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails du cours.
    - `Modifier`: Ouvre le formulaire de modification.

#### Vue détaillée (Infolist)

La vue détaillée d'un cours est définie dans `app/Filament/Resources/CoursResource/Schemas/CourInfolist.php`.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'un cours contient les champs suivants :

- **Informations du cours**: `SAE`, `Nom du cours`, `Lien vidéo`, `Étape d'accompagnement`, `Cours public`.
- **Contenu**: `Résumé du cours` (éditeur de texte riche).
- **Ressources**: Permet d'ajouter des ressources au cours.


---

## <a name="parametres"></a>PARAMÈTRES

Ce groupe de navigation permet de gérer les accès et les utilisateurs du système.

### Utilisateurs

- **Description**: Gérer les utilisateurs du panel (coachs, responsables de SAE).
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des utilisateurs offre une vue d'ensemble avec des fonctionnalités de recherche, de tri et de filtrage.

- **Colonnes affichées**:
    - `Nom`, `Prénom`, `Email`
    - `Type d'utilisateur` (avec un badge de couleur)
    - `SAE` (Structure d'Accompagnement à l'Entrepreneuriat)
    - `Actif` (icône)
    - `Approuvé` (icône)
    - `Email vérifié` (icône)
    - D'autres colonnes comme `Téléphone`, `Profession`, `Nationalité`, `Genre`, `CGU acceptées`, `Inscrit le`, `Mis à jour le` sont disponibles et peuvent être affichées.

- **Filtres disponibles**:
    - `Type d'utilisateur`
    - `SAE`
    - `Statut d'activité` (Actif/Inactif)
    - `Statut d'approbation` (Approuvé/En attente)
    - `Email vérifié` (Vérifié/Non vérifié)
    - `CGU acceptées`
    - `Profession`
    - `Nationalité`
    - `Genre`
    - `Période d'inscription` (par date)

- **Actions sur les enregistrements**:
    - `Désactiver/Activer`: Change le statut d'activité du compte.
    - `Désapprouver/Approuver`: Change le statut d'approbation du compte.
    - `Suspendre le compte`: Désactive et désapprouve le compte en une seule action.
    - `Réactiver complètement`: Active et approuve le compte en une seule action.

#### Vue détaillée (Infolist)

La vue détaillée d'un utilisateur est organisée en plusieurs sections :

- **Informations Personnelles**: Nom, prénom, email, téléphone, genre, nationalité, adresse, pays de résidence.
- **Statuts**: Statut d'activité, d'approbation, de vérification de l'email et d'acceptation des CGU.
- **Rôle et Affiliation**: Type d'utilisateur, description du rôle, SAE de rattachement.
- **Profil Professionnel**: Profession de l'utilisateur.
- **Statistiques d'Activité**: Date d'inscription, date de dernière modification, et nombre de jours depuis l'inscription.
- **Projets Entrepreneuriaux** (visible pour les entrepreneurs): Nombre de projets, projets en cours, projets financés.
- **Informations Système**: ID de l'utilisateur et statut du token de session.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'un utilisateur est actuellement vide et sera défini dans `UserForm.php`.


### Administrateurs

- **Description**: Gérer les administrateurs de la plateforme.
- **Permissions**: Les utilisateurs authentifiés peuvent accéder à cette ressource.

#### Tableau Principal

Le tableau principal des administrateurs offre une vue d'ensemble avec des fonctionnalités de recherche, de tri et de filtrage.

- **Colonnes affichées**:
    - `Nom`, `Prénom`, `Email`, `Téléphone`
    - `Rôle` (modifiable directement depuis le tableau)
    - `Actif` (icône)
    - `Approuvé` (icône)
    - `Email vérifié` (icône)
    - `Créé le` (date de création)

- **Filtres disponibles**:
    - `Rôle`
    - `Compte actif`
    - `Statut d'approbation`
    - `Email vérifié`
    - `Pays` (par indicatif téléphonique)

- **Actions sur les enregistrements**:
    - `Voir`: Affiche les détails de l'administrateur.
    - `Modifier`: Ouvre le formulaire de modification.

#### Vue détaillée (Infolist)

La vue détaillée d'un administrateur est organisée en plusieurs sections :

- **Informations personnelles**: Nom, prénom, email, statut de vérification de l'email.
- **Contact**: Indicatif, téléphone, et téléphone complet.
- **Rôle et statuts**: Rôle, statut d'activité et d'approbation.
- **Informations système**: Date de création, de modification et token de connexion.

#### Formulaire de Création/Modification

Le formulaire de création et de modification d'un administrateur contient les champs suivants :

- **Informations personnelles**: `Nom`, `Prénom`, `Email`.
- **Contact**: `Indicatif pays`, `Téléphone`.
- **Rôle et permissions**: `Rôle`, `Compte actif`, `Compte approuvé`.
- **Sécurité**: `Mot de passe` (requis à la création).