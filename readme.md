# Présentation du Projet Iybaseed

Ce document offre une vue d'ensemble de l'architecture, de la structure et du fonctionnement de l'application Iybaseed.

## 1. Architecture Technique

L'application est construite sur la **stack TALL** (Tailwind CSS, Alpine.js, Laravel, Livewire), enrichie avec **React** et **Inertia.js** pour une expérience utilisateur moderne et réactive.

*   **Backend : Laravel (PHP 8.2)**
    *   Basé sur Laravel 12, il gère toute la logique métier, l'accès à la base de données (via l'ORM Eloquent), l'authentification, et les autorisations.
    *   Sert de socle pour le framework d'administration Filament.

*   **Panneaux d'Administration : Filament 4**
    *   Fournit des interfaces d'administration rapides et puissantes.
    *   L'application est multi-tenant avec plusieurs panneaux distincts basés sur les rôles des utilisateurs :
        *   `AdminPanelProvider` : Pour les administrateurs globaux.
        *   `SaesPanelProvider` : Le panneau par défaut, pour les gestionnaires de SAE.
        *   `CoachsPanelProvider` : Pour les coachs.
        *   `EntrepreneurPanelProvider` : Pour les entrepreneurs.
    *   Le code de ces panneaux se trouve dans les sous-dossiers de `app/Providers/Filament/` et `app/Filament/`.

*   **Frontend : React & Inertia.js**
    *   L'interface utilisateur est développée avec React pour une interactivité avancée.
    *   **Inertia.js** (`inertiajs/inertia-laravel` et `@inertiajs/react`) agit comme un pont entre le backend Laravel et le frontend React. Il permet de construire une application de type SPA (Single Page Application) sans avoir à créer une API REST/GraphQL complète.
    *   Les composants React se trouvent dans `resources/js/`.

*   **Styling & Assets : Tailwind CSS & Vite**
    *   **Tailwind CSS** est utilisé pour le design de l'interface, offrant un système de classes utilitaires. Des bibliothèques comme `radix-ui`, `lucide-react` et `tailwindcss-animate` sont utilisées pour des composants UI modernes.
    *   **Vite** est le bundler d'assets qui compile le CSS et le JavaScript (`laravel-vite-plugin`).

## 2. Structure des Dossiers Principaux

La structure suit les conventions de Laravel.

*   `app/`: Contient le cœur de l'application.
    *   `Models/`: Les modèles Eloquent qui représentent les tables de la base de données (`User`, `Sae`, `Projet`, `DemandeAccompagnement`, etc.).
    *   `Filament/`: Les "Resources", "Pages", et "Widgets" qui construisent les panneaux d'administration, organisés par rôle.
    *   `Http/Controllers/`: Contrôleurs gérant les requêtes HTTP.
    *   `Policies/`: Classes de politique de sécurité pour contrôler l'accès aux modèles.
    *   `Providers/Filament/`: Contient la configuration de haut niveau pour chaque panneau Filament.

*   `database/`: Tout ce qui concerne la base de données.
    *   `migrations/`: Fichiers de création et de modification de la structure de la base de données.
    *   `factories/`: Usines de modèles pour générer des données de test.
    *   `seeders/`: Fichiers pour peupler la base de données.

*   `resources/`: Contient les vues et les assets bruts.
    *   `js/`: Code source JavaScript et composants React.
    *   `css/`: Feuilles de style, y compris les thèmes pour chaque panneau Filament.
    *   `views/`: Templates Blade, principalement pour la coquille de base utilisée par Inertia.

*   `routes/`: Définition des URLs de l'application (`web.php`, `auth.php`).

*   `config/`: Fichiers de configuration de l'application (base de données, mail, services, etc.).

## 3. Fonctionnement Général

L'application est une plateforme de mise en relation et de gestion pour l'écosystème entrepreneurial.

1.  **Utilisateurs & Rôles** : Le système est basé sur des rôles stricts (`TypeUserEnum`). Chaque utilisateur (Admin, SAE, Coach, Entrepreneur) a accès à un panneau d'administration dédié avec des fonctionnalités spécifiques.

2.  **Flux Principal** :
    *   Un **Entrepreneur** peut s'inscrire et créer un **Projet**.
    *   Il peut soumettre une **Demande d'Accompagnement** à une **SAE** (Structure d'Accompagnement à l'Entrepreneuriat).
    *   La **SAE** examine la demande et peut l'accepter ou la refuser.
    *   Si acceptée, la SAE peut assigner un **Coach** au projet de l'entrepreneur.
    *   L'entrepreneur travaille sur son projet, soumet des livrables (`LivrableProjet`), et suit des programmes (`ProgrammeAccompagnement`).

3.  **Autres Fonctionnalités** :
    *   **Gestion de contenu** : Un système de blog/articles (`Post`, `PostCategory`).
    *   **Ressources Pédagogiques** : Gestion de cours et de ressources (`Cour`, `RessourceCour`).
    *   **Opportunités** : Publication d'opportunités pour les entrepreneurs.

## 4. Commandes Utiles

*   **Installation des dépendances** :
    ```bash
    composer install
    npm install
    ```

*   **Lancer l'environnement de développement** (serveur PHP, file d'attente et Vite) :
    ```bash
    composer run dev
    ```

*   **Lancer les tests** :
    ```bash
    composer run test
    ```

*   **Formatter le code** (avec Prettier) :
    ```bash
    npm run format
    ```

*   **Analyser et corriger le code** (avec ESLint) :
    ```bash
    npm run lint
    ```
