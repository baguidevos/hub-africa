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