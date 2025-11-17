# Guide Utilisateur des Panels d'Administration

Ce document sert de guide complet pour les utilisateurs des différents panels d'administration de l'application. Chaque section est dédiée à un panel spécifique (Admin, Coachs, Entrepreneur, Saes) et détaille les fonctionnalités disponibles à travers ses différentes "Ressources".

Une "Ressource" est une interface qui permet de gérer un type de données spécifique (par exemple, les utilisateurs, les projets, les cours). Pour chaque ressource, ce guide explique son rôle, les informations que vous pouvez y trouver et les actions que vous pouvez y effectuer.

---

# 1. Panel Administrateur (`Admin`)

Ce panel offre un contrôle centralisé et complet sur l'ensemble des données de l'application. Il est destiné aux administrateurs système.

## Arborescence des Ressources

Voici la structure des fichiers pour les ressources disponibles dans le panel Admin. Chaque dossier principal correspond à une ressource de gestion.

```
C:\USERS\BAGUI\HERD\FILAMENT\IYBASEEDPROJECT\APP\FILAMENT\ADMIN\RESOURCES
├───AccompagnementActifs
│   └───...
├───Admins
│   └───...
├───Cours
│   └───...
├───DemandeAccompagnements
│   └───...
├───DocumentsSaes
│   └───...
├───Entrepreneurs
│   └───...
├───LivrableProjets
│   └───...
├───Notations
│   └───...
├───ProgrammeAccompagnements
│   └───...
├───Projets
│   └───...
├───RessourceCours
│   └───...
├───Saes
│   └───...
├───TypeDocumentSaes
│   └───...
├───TypeLivrableEntrepreneurs
│   └───...
├───TypeSaes
│   └───...
└───Users
    └───...
```

## Documentation des Ressources

Ci-dessous se trouve le détail de chaque ressource de gestion.

### 1.1. Gestion des Accompagnements Actifs

Cette ressource permet de lier un entrepreneur, un programme d'accompagnement et une SAE (Structure d'Accompagnement à l'Entrepreneuriat) pour suivre l'évolution d'un accompagnement en cours.

#### Vue d'ensemble (Tableau)

Le tableau principal liste les accompagnements actifs et fournit les informations suivantes :

-   **Entrepreneur** : Le nom de l'entrepreneur concerné.
-   **Programme** : Le nom du programme d'accompagnement.
-   **SAE** : Le nom de la SAE.
-   **Statut** : Le statut actuel de l'accompagnement (Ex: "En cours", "Terminé"). Ce champ est modifiable directement depuis le tableau.
-   **Début** : La date de début de l'accompagnement.
-   **Fin prévue** : La date de fin initialement planifiée.
-   **Fin réelle** : La date à laquelle l'accompagnement s'est réellement terminé.

Vous pouvez **filtrer** la liste par statut, par SAE ou par programme. Vous pouvez également **rechercher** par nom d'entrepreneur, de programme ou de SAE.

#### Création / Édition (Formulaire)

Le formulaire de création ou de modification d'un accompagnement actif est divisé en deux sections :

**1. Relations :**
*   **SAE** : Un menu déroulant pour sélectionner la SAE partenaire.
*   **Entrepreneur** : Un menu déroulant pour sélectionner l'entrepreneur.
*   **Programme d'accompagnement** : Un menu déroulant pour sélectionner le programme.

**2. Dates et statut :**
*   **Date de début** : Champ date/heure requis pour marquer le début de l'accompagnement.
*   **Date de fin prévue** : Champ date/heure pour la fin planifiée.
-   **Date de fin réelle** : Champ date/heure pour la fin effective.
-   **Statut** : Un menu déroulant pour définir le statut de l'accompagnement.

#### Actions disponibles

-   **Voir** : Consulter les détails d'un accompagnement.
-   **Modifier** : Ouvrir le formulaire pour éditer les informations.
-   **Supprimer** : Effacer un enregistrement.
-   **Suppression en masse** : Supprimer plusieurs accompagnements en une seule fois.

### 1.2. Gestion des Administrateurs

Cette ressource, située dans le groupe de navigation "Paramètres", est utilisée pour gérer les comptes des administrateurs et des autres membres du personnel ayant accès au back-office.

#### Vue d'ensemble (Tableau)

Le tableau de bord liste tous les administrateurs avec les colonnes suivantes :

-   **Nom** et **Prénom** : Identité de l'administrateur.
-   **Email** : Adresse email de connexion (cliquable pour copier).
-   **Téléphone** : Numéro de téléphone complet avec l'indicatif pays.
-   **Rôle** : Le rôle de l'utilisateur (Ex: "Admin", "Manager"). Ce champ est modifiable directement depuis le tableau.
-   **Actif** : Une icône indique si le compte est activé ou désactivé.
-   **Approuvé** : Une icône indique si le compte a été approuvé.
-   **Email vérifié** : Une icône indique si l'adresse email a été confirmée par l'utilisateur.

De multiples **filtres** sont disponibles pour affiner la recherche, notamment par rôle, statut (actif/inactif), approbation, vérification de l'email et pays.

#### Création / Édition (Formulaire)

Le formulaire est structuré en quatre sections :

**1. Informations personnelles :**
*   **Nom**, **Prénom**, et **Email** : Informations de base requises pour le compte.

**2. Contact :**
*   **Indicatif pays** et **Téléphone** : Pour enregistrer le numéro de contact.

**3. Rôle et permissions :**
*   **Rôle** : Assigner un rôle spécifique à l'utilisateur.
*   **Compte actif** : Un interrupteur pour activer ou désactiver le compte.
*   **Compte approuvé** : Un interrupteur pour approuver manuellement un compte.

**4. Sécurité :**
*   **Mot de passe** : Pour définir ou réinitialiser le mot de passe de l'utilisateur. Ce champ est obligatoire lors de la création.

#### Actions disponibles

-   **Voir** : Consulter la fiche détaillée d'un administrateur.
-   **Modifier** : Ouvrir le formulaire pour éditer les informations.
-   **Suppression en masse** : Permet de supprimer plusieurs comptes administrateurs en une seule opération. (Note : La suppression individuelle n'est pas activée pour des raisons de sécurité).

### 1.3. Gestion des Cours

Cette ressource, située dans le groupe de navigation "Formations", permet de créer et gérer les cours en ligne disponibles pour les entrepreneurs.

#### Vue d'ensemble (Tableau)

Le tableau de bord liste tous les cours et affiche les informations suivantes :

-   **Nom du cours** : Le titre du cours.
-   **Cours** : Un court extrait du résumé du cours.
-   **Lien vidéo** : Une miniature de la vidéo du cours (généralement depuis YouTube) qui est un lien direct vers celle-ci.
-   **Est public** : Une icône indique si le cours est accessible à tous ou non.
-   **Niveau** : Affiche l'étape d'accompagnement requise pour que l'entrepreneur puisse voir ce cours.
-   **Nombre de ressource** : Le nombre de fichiers ou de liens attachés à ce cours.

En l'absence de cours, un bouton "Créer un cour" est affiché pour en ajouter un rapidement.

#### Création / Édition (Formulaire)

Le formulaire de création ou de modification d'un cours est divisé en trois sections :

**1. Informations du cours :**
*   **SAE** : Permet d'associer le cours à une SAE spécifique.
*   **Nom du cours** : Le titre du cours (obligatoire).
*   **Lien vidéo** : L'URL de la vidéo principale du cours (obligatoire).
*   **Étape d'accompagnement** : Un menu déroulant pour choisir à quelle étape du parcours de l'entrepreneur ce cours doit apparaître.
*   **Cours public** : Un interrupteur pour rendre le cours visible par tous, indépendamment de l'étape d'accompagnement.

**2. Contenu :**
*   **Résumé du cours** : Un éditeur de texte riche pour décrire le contenu du cours, ajouter des listes, des images, etc.

**3. Ressources :**
*   Cette section permet d'attacher du matériel pédagogique supplémentaire au cours, comme des documents PDF, des liens externes, ou d'autres fichiers pertinents.

#### Actions disponibles

-   **Voir** : Consulter la page détaillée d'un cours.
-   **Modifier** : Ouvrir le formulaire pour éditer les informations du cours.
-   **Suppression en masse** : Permet de supprimer plusieurs cours en une seule opération.

### 1.4. Gestion des Demandes d'Accompagnement

Cette ressource, située dans le groupe de navigation "Saes", centralise toutes les demandes d'accompagnement initiées par les entrepreneurs. Elle permet de les examiner, de les approuver ou de les rejeter.

#### Vue d'ensemble (Tableau)

Le tableau principal liste toutes les demandes et fournit les informations suivantes :

-   **Entrepreneur** : Le nom de l'entrepreneur qui a fait la demande.
-   **Programme** : Le programme d'accompagnement souhaité.
-   **SAE** : La SAE concernée par la demande.
-   **Statut** : Le statut actuel de la demande (Ex: "En attente", "Approuvée", "Rejetée"). Ce champ est modifiable directement depuis le tableau pour un traitement rapide.
-   **Date demande** : La date à laquelle la demande a été soumise.

Des **filtres** sont disponibles pour trier les demandes par statut ou par SAE. Un filtre spécial permet également d'afficher les demandes qui ont été mises à la corbeille.

#### Création / Édition (Formulaire)

Le formulaire permet de créer ou de modifier une demande d'accompagnement.

**1. Relations :**
*   **SAE** : Sélection de la SAE concernée.
*   **Entrepreneur** : Sélection de l'entrepreneur à l'origine de la demande.
*   **Programme d'accompagnement** : Sélection du programme désiré. Ce menu est filtré automatiquement pour ne montrer que les programmes offerts par la SAE sélectionnée.

**2. Informations de la demande :**
*   **Statut de la demande** : Permet de définir ou de mettre à jour le statut de la demande.
*   **Date de demande** : La date de la demande (par défaut, la date du jour).

#### Actions disponibles

-   **Voir** : Consulter les détails d'une demande.
-   **Modifier** : Ouvrir le formulaire pour éditer la demande.
-   **Actions en masse** :
    -   **Supprimer** : Met les demandes sélectionnées à la corbeille.
    -   **Forcer la suppression** : Supprime définitivement les demandes.
    -   **Restaurer** : Restaure les demandes depuis la corbeille.

### 1.5. Gestion des Documents des SAE

Cette ressource, située dans le groupe de navigation "Saes", est une bibliothèque de documents pour les SAEs. Elle permet de téléverser, de catégoriser et de partager des fichiers importants.

#### Vue d'ensemble (Tableau)

Le tableau de bord liste tous les documents avec les colonnes suivantes :

-   **Titre** : Le titre du document.
-   **SAE** : La SAE à laquelle le document est rattaché.
-   **Type de document** : La catégorie du document (Ex: "Rapport", "Présentation").
-   **Utilisateur** : L'utilisateur qui a ajouté le document.
-   **Public** : Une icône indique si le document est visible publiquement ou non.

Vous pouvez **filtrer** la liste par SAE, par type de document ou par visibilité (public/privé).

#### Création / Édition (Formulaire)

Le formulaire permet de téléverser un nouveau document ou de modifier un document existant.

**1. Relations :**
*   **SAE** : Sélection de la SAE à laquelle le document appartient.
*   **Utilisateur** : Permet d'associer le document à un utilisateur (filtré par la SAE sélectionnée).
*   **Type de document** : Catégorise le document (filtré par la SAE sélectionnée).

**2. Informations du document :**
*   **Titre du document** : Le nom du fichier (obligatoire).
*   **Texte du lien** : Un texte court pour les URL, généré automatiquement à partir du titre.
*   **Fichier** : Le champ pour téléverser le fichier. Le fichier sera stocké dans un dossier spécifique à la SAE.
*   **Lien Google Drive** : Un champ alternatif pour lier un document depuis Google Drive.
*   **Document public** : Un interrupteur pour contrôler la visibilité du document.

#### Actions disponibles

-   **Rendre public / non public** : Un bouton pour changer rapidement la visibilité du document directement depuis le tableau.
-   **Voir** : Consulter la page de détails du document.
-   **Modifier** : Ouvrir le formulaire pour éditer les informations du document.
-   **Supprimer** : Efface l'enregistrement de la base de données et supprime le fichier associé du serveur.
-   **Actions en masse** : Permettent de supprimer (normalement ou définitivement) ou de restaurer plusieurs documents à la fois.

### 1.6. Gestion des Entrepreneurs

Cette ressource, située dans le groupe de navigation "Entrepreneur", est le cœur de la gestion des entrepreneurs. Elle permet de créer, consulter et modifier en détail le profil de chaque entrepreneur.

#### Vue d'ensemble (Tableau)

Le tableau de bord offre une vue complète et groupée des entrepreneurs. Par défaut, la liste est **groupée par SAE**.

Le tableau est organisé en plusieurs groupes de colonnes :

-   **Groupe "S.A.E."** :
    -   **Nom S.A.E.** : Le nom de la structure d'accompagnement.
    -   **Logo S.A.E.** : Le logo de la structure.

-   **Groupe "Informations Personnelles"** :
    -   Affiche par défaut le **Nom**, **Prénom**, **Genre**, et **Téléphone**.
    -   De nombreuses autres colonnes (`Profession`, `Nationalité`, `Adresse`, etc.) sont disponibles et peuvent être affichées via le menu de sélection des colonnes.

-   **Groupe "Projet"** :
    -   **Nom du projet** : Le nom du projet de l'entrepreneur (si disponible).
    -   **Niveau d'accompagnement** : L'étape actuelle du projet, affichée sous forme de badge.
    -   **Logo du projet** : Le logo du projet.

Un filtre est disponible pour inclure les entrepreneurs mis à la corbeille.

#### Création / Édition (Formulaire)

Le formulaire de création et d'édition est très complet et divisé en plusieurs sections logiques pour capturer un maximum d'informations.

**1. Informations de connexion :**
*   **Nom, Prénom, Email** : Informations de base pour la création du compte utilisateur.
*   **Mot de passe** : Permet de définir le mot de passe lors de la création.
*   **SAE de provenance** : Pour lier l'entrepreneur à sa structure d'origine.

**2. Informations personnelles supplémentaires :**
*   Champs pour le **genre**, le **téléphone**, la **profession**, la **nationalité**, l'**adresse** et le **pays de résidence**.

**3. Informations supplémentaire (Qualitatives) :**
*   **Niveau d'étude, Statut professionnel, Domaine d'étude**.
*   Des éditeurs de texte riche pour détailler les **passions**, les **réalisations personnelles**, la **motivation pour le projet** et la **plus grande faiblesse** de l'entrepreneur.

#### Actions disponibles

-   **Voir** : Consulter le profil complet et détaillé de l'entrepreneur.
-   **Modifier** : Ouvrir le formulaire pour éditer toutes les informations.
-   **Actions en masse** : Permettent de supprimer (mettre à la corbeille), forcer la suppression ou restaurer plusieurs profils d'entrepreneurs à la fois.

### 1.7. Navigateur de Projets (pour les Livrables)

Cette ressource, bien que nommée "Livrable Projets", fonctionne comme un **navigateur visuel pour les projets**. Son objectif principal est de fournir un accès rapide à la section des livrables de chaque projet.

#### Vue d'ensemble (Grille de Projets)

L'écran principal n'affiche pas une table de livrables, mais une **grille de cartes**, où chaque carte représente un **projet**.

-   Chaque carte affiche une **icône de dossier** et le **nom du projet**.
-   En cliquant sur l'icône ou le nom, vous êtes redirigé vers la page de gestion des **livrables spécifiques à ce projet**.

Cette interface est donc un portail visuel pour explorer les projets et accéder directement à leurs documents associés.

#### Création / Édition

*   **Création** : Le bouton "Nouveau" ouvre un formulaire pour créer une entrée de **livrable**, et non un projet. Ce formulaire permet de lier un fichier ou un lien à un projet et un entrepreneur existant.
*   **Modification** : L'action de modification sur les cartes de projet n'est pas fonctionnelle dans ce contexte, car elle tente d'ouvrir un formulaire de livrable avec les informations d'un projet.

#### Actions disponibles

-   **Naviguer vers les livrables** : L'action principale est de cliquer sur un projet pour voir ses livrables.
-   **Créer un nouveau livrable** : Permet d'ajouter une nouvelle entrée de livrable à un projet.

### 1.8. Gestion des Notations

Cette ressource, située dans le groupe de navigation "Saes", est dédiée à l'évaluation et à la notation des entrepreneurs dans le cadre de leurs programmes d'accompagnement.

#### Vue d'ensemble (Tableau)

Le tableau de bord liste toutes les notations enregistrées et fournit un aperçu rapide :

-   **Entrepreneur** : Le nom de l'entrepreneur évalué.
-   **Programme** : Le programme d'accompagnement concerné par la notation.
-   **Score** : La note obtenue, affichée sur 20 sous forme de badge coloré pour une identification rapide du niveau de performance :
    -   <span style="color:red;">Rouge</span> pour un score faible (1-2).
    -   <span style="color:orange;">Orange</span> pour un score moyen (3).
    -   <span style="color:green;">Vert</span> pour un bon score (4-5).
-   **Feedback** : Un court extrait du feedback donné, avec le texte complet visible au survol de la souris.

Il est possible de filtrer les notations par programme d'accompagnement.

#### Création / Édition (Formulaire)

Le formulaire permet de créer ou de modifier une évaluation détaillée.

**1. Notation :**
*   **Demande d'accompagnement** : Un champ obligatoire pour lier la notation à une demande spécifique. Le menu déroulant affiche le nom de l'entrepreneur et le programme pour faciliter la sélection.
*   **Score** : Un champ pour entrer la note numérique obtenue.

**2. Évaluations détaillées :**
*   **Feedback** : Un éditeur de texte riche pour fournir un retour constructif et détaillé.
*   **Observations** : Un champ de texte simple pour des remarques ou observations générales.
*   **Actions correctives** : Un éditeur de texte riche pour suggérer des pistes d'amélioration ou des actions à entreprendre.

#### Actions disponibles

-   **Voir** : Consulter la fiche de notation complète.
-   **Modifier** : Ouvrir le formulaire pour éditer la notation.
-   **Supprimer** : Effacer un enregistrement de notation.
-   **Suppression en masse** : Permet de supprimer plusieurs notations en une seule fois.