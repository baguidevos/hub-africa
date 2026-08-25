Viewed ARCHITECTURE.md:1-800
Viewed README.md:1-101
Viewed composer.json:1-92
Listed directory Models

Voici une synthèse détaillée de ce que représente ce projet :

---

### 1. 🎯 Vision et Objectif du Projet
Le projet (**Hub Africa** / **Iybaseed**) est une **plateforme complète de gestion, de suivi et de mise en relation dédiée à l'écosystème entrepreneurial**. 

Elle connecte et synchronise l'ensemble des acteurs clés du cycle d'incubation et d'accélération de projets en Afrique :
* Les **Porteurs de projets (Entrepreneurs)**
* Les **Structures d'Accompagnement à l'Entrepreneuriat (SAE)** *(incubateurs, pépinières, accélérateurs)*
* Les **Coachs & Mentors**
* Les **Administrateurs globaux** de la plateforme

---

### 2. 👥 Les 4 Pôles Métier (Multi-Panels Filament)

L'application exploite une architecture multi-portails (panels dédiés et cloisonnés selon les rôles) :

1. **Panel Administrateur (`AdminPanelProvider`)** :
   * Supervision globale de l'écosystème (utilisateurs, SAE, universités, partenaires).
   * Gestion de contenu transversale : blog/articles, catégories, tags.
   * Gestion des événements, des formulaires dynamiques et des métriques globales.

2. **Panel SAE (`SaesPanelProvider`)** :
   * Réception et traitement des **demandes d'accompagnement**.
   * Création et suivi des **programmes d'accompagnement**.
   * Assignation des coachs aux entrepreneurs / projets actifs.
   * Suivi de la conformité, des documents SAE et de l'évolution des cohortes.

3. **Panel Coach (`CoachsPanelProvider`)** :
   * Tableau de bord dédié aux coachs.
   * Suivi des projets et des entrepreneurs assignés.
   * Revue, feedback et notation des **livrables de projet**.

4. **Panel Entrepreneur (`EntrepreneurPanelProvider`)** :
   * Création et gestion de la fiche de projet et du Business Plan.
   * Soumission de demandes d'accompagnement auprès des SAE.
   * Dépôt des livrables selon les étapes du parcours.
   * Accès aux cours et ressources pédagogiques.

---

### 3. 🛠️ Stack & Architecture Technique

* **Backend** :
  * **[Laravel 12](file:///c:/Users/D3vOs/Projets/Laravel/Web/hub-africa/composer.json)** (PHP 8.2+)
  * Approche orientée domaine : utilisation poussée d'**Enums typés**, de **Services/Actions** (`app/Actions`), de **Policies** pour la sécurité et de relations Eloquent riches.
* **Panels d'Administration & Espaces Dédiés** :
  * **[Filament v4](file:///c:/Users/D3vOs/Projets/Laravel/Web/hub-africa/app/Filament)** : structuration avec Clusters, Form Schemas, Infolists personnalisées (lecteurs audio/vidéo/PDF) et Table Schemas.
* **Frontend Public & Espace Utilisateur Réactif** :
  * **React 18 / 19** avec **Inertia.js** (expérience SPA sans overhead d'API REST séparée).
  * **Tailwind CSS**, composants Radix UI et Lucide Icons.
  * Bundler **Vite**.
* **Fonctionnalités avancées** :
  * Moteur de formulaires dynamiques (`Form`, `FormResponse`).
  * Système de gestion de ressources pédagogiques multimédia (`Cour`, `RessourceCour`).
  * Gestion d'événements et de participants.
  * Export de données et reporting (`filament-export`, `openspout`).

---

### 4. 🔄 Flux Métier Principal
```mermaid
flowchart LR
    E[Entrepreneur] -->|1. Crée Projet & Demande| S[SAE]
    S -->|2. Valide & Crée Accompagnement| A[Accompagnement Actif]
    S -->|3. Assigne| C[Coach]
    E -->|4. Soumet Livrables & BP| C
    C -->|5. Évalue & Note| E
```