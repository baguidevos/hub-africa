**Titre :** `feat: Refonte des formulaires et ajout des accompagnements actifs`

**Description :**
```
Cette mise à jour majeure introduit plusieurs nouvelles fonctionnalités et améliorations.

Refonte du système de formulaires :
- L'ancienne fonctionnalité "Formulaires" a été entièrement remplacée par une nouvelle implémentation "Forms", plus robuste et flexible.
- Suppression des anciennes ressources, modèles et migrations liés aux formulaires, opportunités et personas.
- Ajout des nouvelles ressources `FormResource` et `FormResponseResource`.

Ajout des fonctionnalités `AccompagnementActif` et `Notation` :
- Mise en place d'une nouvelle ressource pour le suivi des accompagnements actifs.
- Ajout d'un système de notation.

Améliorations diverses :
- Mise à jour de plusieurs ressources Filament et modèles existants.
- Nettoyage de la base de données par la suppression d'anciennes migrations.
- Ajout d'un journal des modifications (`changelog.md`).
```

# Journal des modifications

## [Non publié] - 2025-10-10

### Modifié

-   **Refactorisation Majeure des Panels Filament :**
    -   **Panel Admin :** Mise à jour de nombreuses ressources pour standardiser l'interface (Business Plans, Demandes, Documents, Entrepreneurs, etc.).
    -   **Clusters :**
        -   **Blog & Evenement :** Réorganisation et standardisation des ressources au sein des clusters.
        -   **Profile :** Harmonisation des pages de profil (Autres Infos, Compte, Mot de passe) pour les différents types d'utilisateurs (Coach, Entrepreneur).
    -   **Panel Coach :**
        -   Refonte du tableau de bord (`CoachDashboard`) et des pages de données (`DataGroup`).
        -   Amélioration de la gestion des projets et de l'affichage des détails (`DataGroupDetailProjet`).
        -   Mise à jour de la ressource `ProjetResource` et de la table des projets.
    -   **Panel Entrepreneur :**
        -   Amélioration du tableau de bord (`EntrepreneurDashboard`) et de la page de gestion de projet.
        -   Mise à jour des ressources pour les cours, les demandes d'accompagnement et les livrables.
        -   Standardisation des formulaires et des tables.
    -   **Panel SAE :**
        -   Mise à jour des pages principales du panel SAE (`DashBoardSae`, `Coachs`, `Entrepreneurs`, `LivrablesEntrepreneur`).

**Message de commit associé :**
**Titre :** `feat: Refactorisation des ressources et unifications des panels`

**Description :**
```
Cette mise à jour se concentre sur une refactorisation majeure des ressources Filament à travers les différents panels (Admin, Coach, Entrepreneur, SAE).

Changements principaux:
- Unification et standardisation des vues et des composants pour les SAEs et les Coachs.
- Amélioration de la navigation et de la structure des clusters dans les panels.
- Refactorisation des ressources pour une meilleure maintenabilité et réutilisabilité.
- Correction de divers bugs et améliorations de l'expérience utilisateur dans les panels.
```


## [Non publié] - 2025-10-08

### Ajouté

-   **Commentaires sur les demandes d'accompagnement :**
    -   Ajout d'un champ `commentaire` à la table `demande_accompagnements` via une nouvelle migration.
    -   Mise à jour du formulaire et de l'affichage pour inclure les commentaires.
-   **Affichage des notations :**
    -   Ajout du composant `resources/views/components/lire_notation.blade.php` pour visualiser une notation.

### Modifié

-   **Panel Entrepreneur :**
    -   Mise à jour de la page de gestion de projet (`app/Filament/Entrepreneur/Pages/Projet.php`).
    -   Amélioration des vues, formulaires et tables pour les demandes d'accompagnement.
    -   Mise à jour des composants Blade `lire_demande_vue` et `vue-projet-entrepreneur`.
-   **Modèles :**
    -   **DemandeAccompagnement :** Ajout du champ `commentaire` aux attributs remplissables (`fillable`).
    -   **Notation & Entrepreneur :** Mise à jour des modèles pour ajuster les relations et prendre en charge les nouvelles fonctionnalités.
-   **Documentation :**
    -   Mise à jour des fichiers `readme.md` et `readme2.md`.

## [Non publié] - 2025-10-07

### Ajouté

-   **Nouvelle fonctionnalité `AccompagnementActif` :**
    -   Ajout de `AccompagnementActifResource` pour Filament.
    -   Ajout du modèle `AccompagnementActif` et de la migration correspondante.
    -   Ajout de l'énumération `StatutAccompagnementActifEnum`.
-   **Refonte complète de "Formulaires" vers "Forms" :**
    -   Ajout de `FormResource` et `FormResponseResource` pour Filament.
    -   Ajout des modèles `Form` et `FormResponse` et des migrations correspondantes.
    -   Ajout du `FormSeeder`.
    -   Ajout du composant Livewire `FormRenderer` pour afficher les formulaires.
-   **Nouvelle fonctionnalité `Notation` :**
    -   Ajout du modèle `Notation` et de la migration correspondante.
-   **Nouvelle Règle de validation :**
    -   Ajout de `EntrepreneurPeutFaireDemandeRule`.
-   **Frontend :**
    -   Ajout de `public/app.js` et `public/style.css`.
-   **Documentation :**
    -   Ajout de `readme2.md`.

### Modifié

-   **Filament :**
    -   Mise à jour de `ProjetResource`, `DemandeAccompagnementResource`, et `ProgrammeAccompagnementResource`.
    -   Modification de la page `EntrepreneurRegister`.
    -   Mise à jour du widget `SAEStatsOverview`.
-   **Modèles :**
    -   Mise à jour des modèles `DemandeAccompagnement`, `Entrepreneur`, `ProgrammeAccompagnement`, `Projet`, et `Sae`.
-   **Base de données :**
    -   Mise à jour de `ProgrammeAccompagnementFactory` et `ProjetFactory`.
    -   Modification de plusieurs migrations pour s'aligner sur les changements des modèles.
    -   Mise à jour du `DatabaseSeeder`.
-   **Configuration :**
    -   Modification de `.gitignore`, `laradumps.yaml`, et `routes/web.php`.
-   **Vues :**
    -   Mise à jour de divers templates Blade et thèmes CSS.

### Supprimé

-   **Ancienne fonctionnalité "Formulaires" :**
    -   Suppression de l'ancienne `FormulaireResource` et de tous les fichiers associés (modèles, migrations, pages Filament).
-   **Ancienne fonctionnalité "Opportunites" :**
    -   Suppression de `OpportuniteResource`, du modèle et de la migration.
-   **Ancienne fonctionnalité "Personas" :**
    -   Suppression de `PersonaResource`, du modèle et de la migration.
-   **Ancienne fonctionnalité "ReponseFormulaires" :**
    -   Suppression de `ReponseFormulaireResource`, du modèle et de la migration.
-   **Anciennes Migrations :**
    -   Suppression de plusieurs anciens fichiers de migration qui ajoutaient des colonnes, afin de nettoyer le schéma de la base de données.
