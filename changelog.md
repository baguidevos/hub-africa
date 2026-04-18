# Changelog - 18 Avril 2026

## [En cours] - 2026-04-18

### Ajouté
- **Suivi en temps réel des participants aux événements :**
  - Mise à jour du `EventController` pour inclure le compte exact des participants via `withCount('participants')` dans les vues liste et détail.
  - Implémentation d'un état local (`useState`) dans `event-detail.tsx` pour permettre une mise à jour instantanée du nombre d'inscrits et de la barre de progression sans rechargement de page.
  - Correction de la logique de fermeture de la `RegistrationModal` : la modale reste désormais ouverte 2 secondes après le succès pour afficher le message de confirmation avant de se fermer automatiquement.

### Modifié
- **Refonte du processus d'inscription Entrepreneur :**
  - Simplification du tunnel d'inscription : suppression de l'étape obligatoire de création de projet pour réduire la friction.
  - Activation de la connexion automatique (`auto-login`) dès la validation du compte.
  - Optimisation de la logique de sélection de la SAE de provenance (`requested_sae_id`).
- **Expérience Utilisateur (Inertia) :**
  - Personnalisation de la barre de progression globale : couleur émeraude (`#34d399`), délai de 250ms et activation du spinner.
- **Formulaires Filament :**
  - `EntrepreneurForm` : Rendu du champ SAE optionnel dans les informations personnelles pour plus de flexibilité.
- **Maintenance :**
  - Application de Laravel Pint sur l'ensemble de la base de code pour standardiser l'indentation (method chaining, arrays).

---

# Changelog - 23 Mars 2026

- **Ajustements UI & Communication (Entrepreneur) :**
  - Mise à jour du template d'email `new-entrepreneur-registration` : le bouton redirige désormais vers la vue (`view`) au lieu de l'édition (`edit`) pour plus de sécurité.
  - Désactivation de l'action `EditAction` sur la page `ViewEntrepreneur` pour restreindre les modifications directes depuis la vue.
- **Workflow d'Approbation Entrepreneur (SAE) :**
  - Implémentation d'un système d'adhésion différée : les entrepreneurs ne sont plus rattachés immédiatement à une SAE lors de l'inscription.
  - Ajout des colonnes `requested_sae_id` et `statut_approbation` à la table `entrepreneurs`.
  - Création d'une action "Approuver l'adhésion" dans le panel SAE pour valider les nouveaux entrepreneurs.
  - Système de badges de statut (En attente / Approuvé) dans la liste des entrepreneurs du panel SAE.
  - Restriction d'accès globale dans le panel Entrepreneur : les ressources (Business Plans, Cours, Livrables, Demandes) sont masquées tant que le compte n'est pas approuvé.
  - Mise à jour du Dashboard Entrepreneur : affichage d'un message d'alerte informatif en cas d'approbation en attente.
  - Suppression automatique des widgets de statistiques et d'informations SAE/Coach sur le dashboard si non approuvé.
- **Maintenance & Base de Données :**
  - Normalisation du champ `sae_id` dans la table `entrepreneurs` (nullable avec contrainte `onDelete('set null')`).
  - Amélioration de la méthode `allEntrepreneursQuery()` dans le modèle `Sae` pour inclure les candidatures en attente.

---

# Changelog - 20 Mars 2026

## [En cours] - 2026-03-20

### Ajouté
- **Système de Réinitialisation du Mot de Passe :**
  - Activation de la fonctionnalité `passwordReset()` dans tous les panels Filament (`Admin`, `Coachs`, `Entrepreneur`, `Partenaire`, `Saes`).
  - Ajout des interfaces `CanResetPassword` et des traits `Notifiable` aux modèles `Admin`, `Entrepreneur` et `Partenaire` pour permettre l'envoi des emails de récupération.
  - Configuration de la file d'attente en mode `sync` dans l'environnement local pour assurer l'envoi immédiat des mails transactionnels.
- **Optimisation des Notifications Email :**
  - Mise à jour de 8 templates d'email pour inclure des liens directs vers les ressources Filament (`route()`) au lieu de liens statiques.
  - Redirection intelligente selon le panel cible (Admin, SAE, Coach, Entrepreneur).
- **Amélioration de l'Inscription Coach :**
  - Refonte du Wizard d'inscription : séparation du choix de la SAE principale et des SAE secondaires en deux étapes distinctes.
  - Ajout de composants `Callout` informatifs pour guider le coach sur l'importance du choix de la structure.
  - Amélioration des messages d'aide et des modales explicatives.

---

# Changelog - 17 Mars 2026

## [En cours] - 2026-03-17

### Ajouté
- **Système d'Inscription aux Événements :**
  - Création du composant `RegistrationModal.tsx` pour permettre aux participants de s'inscrire via un formulaire modal.
  - Implémentation du `ParticipantController` pour gérer l'enregistrement des inscriptions en base de données.
  - Ajout de la route POST `/events/{evenement}/participants` pour le traitement des inscriptions.
  - Validation des inscriptions : vérification de la capacité maximale de l'événement et unicité de l'email par événement.
  - Intégration du bouton d'inscription fonctionnel sur la page `event-detail.tsx`.
- **Gestion des Événements :**
  - Ajout du champ `affiche` (image de l'événement) au modèle `Evenement`.
  - Migration pour la colonne `affiche` dans la table `evenements`.
  - Intégration du composant `FileUpload` pour l'affiche dans les formulaires Filament (Admin et SAE).

### Modifié
- **Navigation & Identité Visuelle :**
  - Mise à jour du `Footer.tsx` : affichage dynamique de l'email de contact (via config) et mise à jour du numéro de téléphone (+228 92 40 70 89).
  - Correction de la navigation vers les détails d'un événement depuis la page d'accueil (utilisation de `Link` au lieu de `div`).
  - Standardisation des données envoyées par `EventController` et `HomeController` pour assurer la cohérence avec le modèle (id, dates, lieu, statut, participants).
  - Utilisation d'une image par défaut (`event_default.png`) quand aucune affiche ou logo SAE n'est disponible.
- **Backend :**
  - Amélioration de la logique de synchronisation des activités lors de l'édition d'un événement dans le panel SAE (via `EditEvenement.php`).

---

# Changelog - 05 Mars 2026

## [En cours] - 2026-03-05

### Ajouté
- **Gestion des Formulaires SAE :**
  - Ajout d'une fonctionnalité de prévisualisation dynamique du formulaire directement depuis la page d'édition.
  - Implémentation d'un en-tête d'actions collant (sticky header) avec les boutons "Enregistrer modification" et "Prévisualiser le rendu".
- **Standardisation Vidéo :**
  - Centralisation de la logique d'extraction et d'affichage des vidéos YouTube dans le modèle `Cour` (`getYoutubeVideoId`, `getYoutubeEmbedUrl`, `getYoutubeThumbnailUrl`).

### Modifié
- **Amélioration UI/UX des Formulaires :**
  - Refonte complète de l'interface de construction de formulaire (`FormairePage` et `FormForm`) : ajout d'icônes descriptives, organisation du schéma en colonnes, et passage des sections en mode repliable par défaut.
  - Modernisation visuelle des pages de rendu des formulaires (`formulaire-test.blade.php` et `complete-form.blade.php`) : design premium, typographie renforcée et support amélioré du mode sombre.
  - Passage en mode pleine largeur (`w-full`) pour les conteneurs de formulaires de test et de complétion.
- **Standardisation des Tables de Cours :**
  - Mise à jour des tables `CoursTable` dans les panels Admin, SAE et Entrepreneur pour utiliser les nouvelles méthodes de rendu vidéo (affichage uniforme des miniatures).
- **Navigation SAE :**
  - Modification des labels de navigation pour plus de clarté : "Vos Documents" et "Vos Types de document".

---

# Changelog - 05 Mars 2026

## [En cours] - 2026-03-05

### Ajouté
- **Niveau d'Accompagnement :**
  - Ajout du niveau "Financement" dans `NiveauAccompagnementEnum`.

### Modifié
- **Modèle `Projet` & Éligibilité :**
  - Le passage au niveau supérieur (`getNextLevel` et `canMoveToNextLevel`) se base désormais sur `etape_actuelle` au lieu de `niveau_accompagnement`.
  - Durcissement de la règle de validation des documents obligatoires : un document doit désormais être validé par son statut **ET** avoir la note minimale requise.
  - Mise à jour conjointe de `etape_actuelle` et `niveau_accompagnement` lors du passage au niveau supérieur.
- **Interface Utilisateur (`DataGroupDetailProjet`) :**
  - Le bouton "Passer au niveau suivant" est désormais toujours affiché mais désactivé s'il n'est pas éligible.
  - Ajout d'une modale de confirmation affichant explicitement le passage du niveau actuel au niveau suivant.
- **Génération de chemins de fichiers :**
  - Amélioration du formatage (slug) des dossiers de livrables dans `GlobalFunctions` et `ProjetsTable`, utilisant explicitement `_` comme séparateur.
- **Modélisation de données :**
  - Ajouts des casts sur `TypeLivrableEntrepreneur` (`est_obligatoire` et `niveau_concerne`).
  - Nettoyage de code (retrait d'un `dd()` oublié dans `LivrableProjetResource`).

---

# Changelog - 28 Février 2026

## [En cours] - 2026-02-28

### Ajouté
- **Système d'Accompagnement :**
  - Implémentation d'une fonctionnalité de passage au niveau supérieur pour les projets dans le panel SAE.
  - Ajout du bouton "Passer au niveau suivant" sur la page de détail du projet (`DataGroupDetailProjet`). Le bouton n'est visible que lorsque tous les documents obligatoires du niveau actuel sont validés (statut valider ou note >= note minimale).

### Modifié
- **Modèle `Projet` :**
  - Ajout de la méthode `getNextLevel()` pour définir la séquence des niveaux d'accompagnement.
  - Ajout de la méthode `canMoveToNextLevel($saeId)` pour vérifier automatiquement l'éligibilité d'un projet au niveau supérieur.

---

# Changelog - 24 Février 2026

## [En cours] - 2026-02-24

### Ajouté
- **Intégrité des données :**
  - Ajout d'une migration pour implémenter la suppression en cascade (`cascadeOnDelete`) sur la clé étrangère `sae_id` de la table `users`. Cela garantit que les utilisateurs (coachs, responsables) sont automatiquement supprimés lorsque leur SAE parente est supprimée.

---

# Changelog - 23 Février 2026

## [En cours] - 2026-02-23

### Ajouté

- **Système de Demande Coach (`DemandeCoach`) :**
  - Création du modèle `DemandeCoach` avec ses relations (`coach`, `entrepreneur`, `programmeAccompagnement`) et le cast `StatutDemandeEnum` sur le champ `statut`.
  - Migration `create_demande_coaches_table` avec clés étrangères vers `users` (coach), `entrepreneurs` et `programme_accompagnements`.
  - **Panel Coach :** Nouvelle ressource `DemandeCoachResource` permettant aux coachs de soumettre une proposition d'accompagnement pour un entrepreneur de leur SAE, en sélectionnant optionnellement un programme d'accompagnement et en rédigeant un message.
  - **Panel SAE :** Ressource `DemandeCoachResource` (lecture seule + actions) permettant aux responsables de consulter toutes les demandes, de les **Accepter** (crée automatiquement un `AccompagnementActif` et notifie le coach) ou de les **Refuser** (avec commentaire obligatoire et notification email).
  - Envoi automatique d'un email transactionnel `DemandeCoachMailable` :
    - **Type `created`** : envoyé au responsable SAE à la création d'une nouvelle demande.
    - **Type `replied`** : envoyé au coach lors d'une acceptation ou d'un refus.
  - Création du Mailable `DemandeCoachMailable` avec sélection du template Blade selon le `$type` (`created` ou `replied`).

- **Vue Profil Coach dans la page Coachs Secondaires :**
  - Ajout d'un bouton **"Profil"** (slide-over) sur chaque ligne de la table `CoachsSecondaires` dans le panel SAE.
  - Le panneau affiche 4 sections : **Identité**, **Appartenance à cette SAE**, **Activité de coaching** (projets, SAEs actives, demandes totales/en attente) et **Résultats des demandes** (acceptées/refusées) — permettant une prise de décision informée.
  - Ajout de la relation `demandesCoach()` (`HasMany`) sur le modèle `User` pour comptabiliser les demandes de chaque coach.

- **Enum `StatutDemandeEnum` :**
  - Ajout de la méthode `badgeClass()` retournant la classe CSS correspondante au statut (acceptée, refusée, en attente).

### Modifié

- **Templates Email Blade — Refonte design premium :**
  - `new-coach-demande-appartenance.blade.php` : Refonte complète avec header dégradé, carte profil candidat structurée, bannière d'information et footer HUB-AFRICA.
  - `demande_coach/created.blade.php` : Nouveau design avec grid Coachs/Entrepreneurs, bloc message doré et bloc programme optionnel.
  - `demande_coach/replied.blade.php` : Refonte avec badge de statut dynamique (vert/rouge/ambre via `@switch`) et bloc commentaire responsable conditionnel.
  - Correction d'une erreur syntaxique PHP (`unexpected token ":"`) causée par des directives `@switch`/`@case` présentes à l'intérieur d'un commentaire Blade `{{-- --}}` qui étaient quand même compilées.
  - Alignement des classes CSS des badges de statut sur les valeurs réelles de l'enum (`status-badge--acceptee`, `status-badge--refusee`, `status-badge--en_attente`).

- **`StatutDemandeEnum` :** Correction de l'indentation dans `getIcon()` et normalisation de l'espacement autour du signe `=` pour `case Refuse`.

### Fix

- **`DemandeCoachMailable`** : Ajout d'une ligne vide pour la lisibilité dans la méthode `envelope()`.
- **Panel SAE - `ManageDemandeCoaches`** : Suppression d'une déclaration de classe dupliquée (`ManageDemandeCoaches extends ManageRecords`) générée par un remplacement imprecis.

---

# Changelog - 19 Février 2026

## [En cours] - 2026-02-19


### Ajouté
- **Gestion des Coachs Secondaires :**
  - Implémentation d'un système permettant aux coachs de demander à rejoindre d'autres SAE (SAE secondaires) depuis leur panel.
  - Ajout de la page **"SAEs Secondaires"** dans le panel Coach avec deux tableaux : "Mes SAEs Secondaires" (suivi des demandes) et "Autres SAEs" (possibilité de rejoindre).
  - Envoi automatique d'une notification en base de données et d'un email (`NewCoachDemandeAppartenance`) aux responsables de la SAE lors d'une nouvelle demande.
  - Ajout de la page **"Coachs Secondaires"** dans le panel SAE (groupe Structure) pour permettre aux responsables de gérer les demandes.
  - Actions **"Accepter"** (active le coach et envoie un email de confirmation) et **"Retirer"** pour les coachs secondaires dans le panel SAE.
  - Création du mailable `SecondaryCoachAccepted` pour notifier les coachs de l'acceptation de leur demande.

### Modifié
- **Panel Coach - Vision des Projets :**
  - Ajout d'un **filtre par SAE** (principale ou secondaire active) dans la table des projets pour permettre aux coachs de segmenter leur travail par structure.
  - Amélioration de la méthode `toutesLesSaes()` dans le modèle `User` pour ne retourner que les SAE secondaires dont le statut est actif.
- **Panel SAE - Attribution de Coach :**
  - Refonte du sélecteur de coach lors de l'attribution d'un projet :
    - Les coachs sont désormais regroupés par catégories : **"Coachs Principaux"** et **"Coachs Secondaires"**.
    - Inclusion des coachs secondaires dans la liste de sélection pour permettre leur assignation aux projets de la structure d'accueil.
  - Correction d'un bug dans `ProjetsTable.php` qui empêchait l'enregistrement effectif de l'attribution du coach en base de données (manque de l'appel à `attach()`).

---

# Changelog - 17 Février 2026

## [En cours] - 2026-02-17

### Ajouté
- **Gestion des SAE à l'inscription :**
  - Ajout d'une fonctionnalité de création de SAE à la volée directement depuis le formulaire d'inscription des entrepreneurs.
  - Implémentation d'une action "En savoir plus" (icône d'aide) sur le champ SAE, ouvrant une modale d'instructions détaillées sur l'ajout de structure ou la "Candidature spontanée".
  - Ajout d'une action "En savoir plus" (icône d'aide) sur le champ **"Niveau d'accompagnement"**, ouvrant une modale explicative pour chaque étape (Préincubation, Incubation, Accélération).
  - Marquage automatique des SAE créées via le formulaire comme `est_officiel`.
  - Ajout des colonnes `est_officiel` et `est_system_sae` à la table `saes` via migrations.
- **Sélecteur de Devise :**
  - Implémentation d'un composant Livewire `CurrencySelector` permettant de changer la devise globale (XOF, USD, EUR).
  - Intégration du sélecteur dans la barre d'outils de la table des projets via le Hook `TOOLBAR_GROUPING_SELECTOR_AFTER`.
  - Persistance de la devise choisie en session pour une utilisation dynamique dans les tables et infolists.
- **Référentiel de Données (Enums) :**
  - Expansion massive des énumérations pour couvrir davantage de pays africains, nationalités et domaines :
    - `IndicatifEnum` : Ajout de nombreux indicatifs téléphoniques africains.
    - `PaysEnum` & `NationaliteEnum` : Ajout d'une liste exhaustive de pays et nationalités.
    - `DomaineProjetEnum` & `DomaineEtudeEnum` : Ajout de dizaines de nouveaux secteurs d'activités et domaines d'études.
- **Notifications Email (HUB-AFRICA) :**
  - Implémentation d'une suite complète de notifications automatisées avec templates Blade professionnels :
    - **Nouvelle demande d'accompagnement** : Alerte envoyée à la SAE lorsqu'un entrepreneur soumet une demande.
    - **Nouvelle inscription entrepreneur** : Notification à la SAE lors de l'inscription d'un porteur de projet.
    - **Verdict de demande** : Email automatique à l'entrepreneur (Accepté/Refusé) incluant le feedback du responsable.
    - **Nouvelle inscription coach** : Alerte envoyée à la SAE lorsqu'un coach rejoint sa structure.
    - **Attribution de projet (Coach)** : Notification au coach lorsqu'un projet lui est assigné.
    - **Attribution de projet (Entrepreneur)** : Notification à l'entrepreneur de l'assignation de son coach et de son expertise.
  - Mise à jour de la signature globale des emails pour refléter la marque **HUB-AFRICA**.

### Modifié
- **Raffinements des Formulaires de Projet :**
  - Standardisation de l'étiquette "odd" en **"ODD"** (Objectifs de Développement Durable) dans les formulaires Admin/SAE, les tables et les infolists.
  - Renommage du champ "Montant investi" en **"Apport personnel dans le projet"** pour une meilleure clarté sémantique.
- **Inscription Entrepreneur :**
  - Les uploads de **Logo** et d'**Affiche** projet sont désormais optionnels.
  - Mise à jour des niveaux d'accompagnement avec des descriptions détaillées (Préincubation, Incubation, Accélération) dans l'énumération `NiveauAccompagnementEnum`.
  - Le champ **"Sae provenance"** est désormais optionnel pour permettre l'inscription de porteurs de projets indépendants.
  - Organisation automatique des livrables des entrepreneurs indépendants dans un dossier `independant/` sur le disque.
- **Interface Utilisateur (UX) :**
  - Colorisation en **orange** du hint d'instruction et en **rouge** du bouton d'ajout de SAE pour une meilleure visibilité dans le formulaire.
  - Mise à jour du thème de couleur (warning) pour les liens "Autre type d'inscription/connexion" dans les modales d'authentification.
  - Rendu optionnel de la majorité des champs SAE (vision, mission, etc.) lorsque la structure est ajoutée par un entrepreneur.
- **Performance & Nettoyage :**
  - Nettoyage des composants `ProjetsTable` et `ListProjets` (suppression de code commenté et imports inutilisés).
  - Optimisation des onglets de filtrage dans `ListProjets`.
- **Configuration :**
  - Mise à jour de `config/translatable.php` pour définir le Français (`fr`) comme langue par défaut et de repli.
- **Maintenance :**
  - Installation du package `ymsoft/filament-money`.

---

# Changelog - 14 Février 2026

## [En cours] - 2026-02-14

### Modifié
- **Contrôle d'accès aux Panels :**
  - Mise en place de restrictions strictes dans le modèle `User` (méthode `canAccessPanel`) : chaque rôle (Entrepreneur, Coach, Responsable, Partenaire, Admin) a accès uniquement à son panel dédié.
- **Gestion des Livrables (SAE) :**
  - Ajout des champs `statut` (Enum: En attente, Validé, Rejeté, À améliorer), `note` et `commentaire_evaluation` sur les livrables.
  - Configuration des seuils de notation par type de livrable : ajout de `note_max` (défaut 20), `note_min_validation` (défaut 10) et `niveau_concerne` dans `TypeLivrableEntrepreneur`.
  - Mise à jour du formulaire d'évaluation (`DataGroupDetailProjet`) pour utiliser dynamiquement la note maximale du type de livrable.
  - Affichage des statuts sous forme de badges et des notes dans la grille des livrables.
- **Intégrité des Données (Suppression en Cascade) :**
  - Implémentation de la logique de suppression en cascade dans le modèle `Entrepreneur` pour nettoyer automatiquement toutes les données liées lors de la suppression d'un compte.
  - **Projet :** Suppression automatique du projet associé, de ses fichiers (logo, affiche), de ses livrables (fichiers inclus), et détachement des relations (Coachs, SAEs, Programmes).
  - **Demande d'Accompagnement :** Suppression automatique des notations et des réponses aux formulaires associées.
  - **Accompagnement Actif :** Suppression automatique des suivis en cours.
  - **Livrables :** Suppression physique des fichiers sur le disque lors de la suppression de l'enregistrement en base de données.
  - **SAE :** Implémentation de la suppression complète d'une SAE (Structure d'Appui à l'Entrepreneuriat).
    - Suppression automatique des données liées : Documents, Formulaires, Programmes d'accompagnement, Événements, Activités, Posts (Blog), Cours.
    - Suppression des utilisateurs associés (Coachs, Responsables).
    - Détachement des relations (Types de SAE, Types de Documents, Entrepreneurs, Projets).
    - Suppression du logo du système de fichiers.

---

# Changelog - 12 Février 2026

## [En cours] - 2026-02-12

### Ajouté
- **Assets :**
  - Nouveau script `resources/js/sidebar.js` pour gérer le défilement automatique vers l'élément actif de la barre latérale.

### Modifié
- **Panel SAE (`SaesPanelProvider`) :**
  - Activation de la barre latérale rétractable sur ordinateur (`sidebarCollapsibleOnDesktop`, `sidebarFullyCollapsibleOnDesktop`).
  - Intégration du script `sidebar.js` dans le thème Vite du panel.
  - Ajustement dynamique de la largeur de la barre latérale pour les invités.
  - Mise à jour de la palette de couleurs primaire avec un vert plus vif.
  - **Filtrage des données :**
    - Restriction des **Réponses aux formulaires**, des **Projets** et des **Documents** à la structure (SAE) de l'utilisateur connecté.
    - Ajout de filtres par **Programme** dans les tables de réponses et de projets.
    - Ajout de filtres par **Domaine**, **Étape** et **Levée de fonds** dans la table des projets.
    - Ajout d'un filtre par **Type de document** dans la table des documents.
- **Configuration Vite :**
  - Ajout de `resources/js/sidebar.js` dans les points d'entrée de build de `vite.config.ts`.

### Fix
- **Vue des Projets (`projet_table_vue`) :**
  - Correction d'une erreur `foreach()` qui survenait lorsque les ODD d'un projet étaient nuls.
  - Sécurisation de l'affichage du nom du projet avec l'opérateur null-safe.

### Authentification & Inscription
- **Login Panel Admin :**
  - Création d'une page de connexion sur mesure `AdminLogin` avec un design premium.
  - Raffinement du rendu du formulaire et de l'action d'authentification pour un meilleur contrôle visuel.
  - Configuration du `AdminPanelProvider` pour utiliser cette nouvelle page.
- **Modales de Liens d'Authentification :**
  - Création de `auth_links_modal.blade.php` pour les liens de **connexion** (affichée après le formulaire via `AUTH_LOGIN_FORM_AFTER`).
  - Création de `register_links_modal.blade.php` pour les liens d'**inscription** (affichée avant le formulaire via `AUTH_REGISTER_FORM_BEFORE`).
  - Intégration dans tous les panels (`Entrepreneur`, `SAE`, `Coach`, `Partenaire`) et dans les vues d'inscription personnalisées.
- **Redirection Post-Login :**
  - Implémentation du middleware `RedirectToPanelMiddleware` pour orienter les utilisateurs vers la sélection de type de compte.
  - Mise à jour de `AuthenticatedSessionController` pour rediriger `/login` vers `/account-type-selection`.

---

# Changelog - 11 Février 2026

## [En cours] - 2026-02-11

### Modifié
- **Ressource SAE (Admin) :**
  - **SaeInfolist** : Refonte complète de la vue détaillée avec une structure en sections (Identification, Logo, Vision/Mission, Services, Entrepreneurs, Statistiques, Infos Système). Ajout d'icônes Heroicons, de badges de couleur, et de calculs de statistiques dynamiques (projets actifs, financements levés, montants totaux).
  - **SaesTable** : Activation du chargement différé (`deferLoading()`) pour optimiser les performances et affichage des logos en format circulaire.

---

# Changelog - 07 Février 2026

## [En cours] - 2026-02-07

### Ajouté
- **Gestion des Domaines et Statuts (Enums) :**
  - Création de `DomaineEtudeEnum`, `DomaineProjetEnum` et `StatutProfessionnelEnum` pour standardiser les sélections dans les formulaires.
- **Validation des Formulaires :**
  - Ajout de messages de validation complets en français pour tous les champs obligatoires dans les formulaires Entrepreneur et Projet.

### Modifié
- **Formulaire Entrepreneur :**
  - Le champ "Niveau d'étude" est désormais un menu déroulant avec une option "Autre" permettant de saisir une valeur personnalisée.
  - Utilisation des nouveaux Enums pour les champs "Domaine d'étude" et "Statut professionnel".
  - Désactivation de la validation obligatoire sur le champ "Précisez votre niveau d'étude" (autre_niveau_etude).
- **Formulaire Projet :**
  - Utilisation de `DomaineProjetEnum` pour le champ "Domaine du projet".
  - Ajout d'une valeur par défaut ("Incubation") pour l'étape actuelle du projet.
- **Inscription Entrepreneur :**
  - Mise à jour des dépendances via `composer update`
  - feat: dynamic email links with Filament routes
  - feat: implementation of delayed SAE association for coaches
  - feat: unified coach approval logic in SAE panel (Users table and Coaches page)
  - fix: make sae_id nullable and add requested_sae_id for pending memberships
  - et publication des assets Filament.
- **Inscription SAE (RegistrationForm) :**
  - Correction de l'enregistrement du téléphone : l'indicatif et le numéro sont désormais stockés dans deux colonnes distinctes au lieu d'être concaténés.
  - Désactivation complète de la connexion automatique après inscription (tous les cas de figure) pour assurer une redirection contrôlée.
  - Correction de l'envoi des notifications en base de données : utilisation de l'instance `$user` locale au lieu de `Auth::user()` (car l'utilisateur n'est plus connecté automatiquement).
  - Mise a jour de la version php de 8.3 a 8.4 en ligne
  - Run composer update en prod
- **CI/CD (Déploiement) :**
  - Correction du workflow `deploy.yml` : réactivation de l'étape "Setup PHP" et configuration explicite de la version PHP à **8.4** pour alignement avec les dépendances du projet.

---

# Changelog - 28 Janvier 2026

## [En cours] - 2026-01-28

### Ajouté
- **Gestion des ODD (Objectifs de Développement Durable) :**
  - Ajout du cast `array` sur le champ `odd` dans le modèle `Projet` pour supporter le stockage JSON des sélections multiples.
  - Mise à jour des vues `projet_table_vue.blade.php`, `projet_card.blade.php` et `vue-projet-entrepreneur.blade.php` pour afficher les ODD sous forme de badges dans une boucle.
- **Panel SAE :**
  - Ajout d'une action "Désassigner le coach" dans la table des projets (`ProjetsTable`).

### Modifié
- **Panel Entrepreneur :**
  - Optimisation des widgets d'information Coach et SAE : ajustement du `columnSpan` et correction de l'affichage du téléphone (sans indicatif séparé) ainsi que du libellé "Projets accompagnés par le coach".
- **Core / Actions :**
  - Correction de la création d'utilisateur (`UserCreateAction`) pour inclure correctement l'indicatif téléphonique lors de la concaténation.
- **Inscription Entrepreneur :**
  - Suppression de l'option `navigate: true` lors de la redirection après inscription dans `EntrepreneurRegister.php` pour assurer une redirection classique stable.

---

# Changelog - 25 Janvier 2026

## [En cours] - 2026-01-25

### Ajouté

- **Tests de fonctionnalités :**
  - Ajout de tests pour le tableau de bord des coachs (`tests/Feature/CoachDashboardTest.php`).
  - Ajout de tests pour la page de gestion des livrables (`tests/Feature/DataGroupTest.php`).
  - Mise à jour des tests pour la liste des entrepreneurs (`tests/Feature/EntrepreneursTest.php`).
  - Ajout des enum pour les ODD et remplacement des champs select par des enums au niveau de `ProjetForm.php`.

- **Identité Visuelle :**
  - Ajout des fichiers favicon (`favicon.ico`, `favicon.svg`).
  - Configuration du favicon sur tous les panels Filament (**Admin**, **Coachs**, **Entrepreneur**, **Partenaire**).

### Modifié

- **Panel Coach - Amélioration UX :**
  - Les dossiers de projets dans la page "Livrables des projets" (`DataGroup.php`) sont désormais des liens cliquables redirigeant vers les détails du projet.

- **Panel Admin - Nettoyage :**
  - Nettoyage du schéma de formulaire de projet (`ProjetForm.php`) : suppression de code commenté et rationalisation des champs de téléchargement.

- **Amélioration UX - Inscription SAE :**
  - Mise à jour du formulaire d'inscription SAE (`RegistrationForm.php`) avec un message d'aide dynamique pour les structures non répertoriées.
  - Ajustement de la disposition du formulaire d'inscription coach (`CoachRegister.php`) pour une meilleure lisibilité.

- **Configuration :**
  - Initialisation du fichier de configuration Filament (`config/filament.php`).



Résumé des améliorations et corrections apportées aujourd'hui sur le projet **IYBA-SEED**.

## 🌟 Nouvelles Fonctionnalités & Améliorations

### 📋 Harmonisation des Formulaires d'Inscription
- **Refactoring via Enums** : Création et intégration de `PaysEnum`, `IndicatifEnum`, `ProfessionEnum` et `NationaliteEnum` pour centraliser les données de sélection.
- **Logique "Autre" Profession** : Implémentation d'un champ texte conditionnel pour la profession "Autre" sur tous les panels (SAE, Coach, Entrepreneur, Partenaire).
- **Validation Renforcée** : Ajout de règles de longueur (min/max) sur les noms et prénoms, et standardisation du format de téléphone.
- **Traduction** : Traduction systématique des messages de validation et des boutons d'action (ex: "Submit" -> "Soumettre").

### 🏗️ Modèles & Logique Métier
- **Modèle Sae** : Ajout de la méthode `formulairesActifs()` pour récupérer uniquement les formulaires ouverts.
- **Modèle Form** : Correction du scope `scopeActifsOuverts` pour inclure les formulaires avec une date de clôture future.
- **UserCreateAction** : Centralisation de la logique de création d'utilisateur pour gérer proprement la profession personnalisée.

### ⚡ Expérience Utilisateur (UX) & Design
- **API hiddenJs** : Migration des logiques de visibilité (étape SAE, profession) vers l'API JS côté client pour une fluidité accrue.
- **Refinement UI** : Ajustement des colonnes dans le formulaire entrepreneur pour une meilleure lisibilité (`columnSpanFull`).
- **Standardisation des Libellés** : Harmonisation des boutons de soumission ("Soumettre le formulaire") à travers tous les panels.

## 🐞 Corrections de Bugs

### 🛠️ Panel SAE - Profil
- **Crash Fix** : Résolution de l'erreur `PropertyNotFoundException` sur les pages "Mot de passe" et "Informations personnelles" en ajoutant les traits manquants et en corrigeant les chemins de vue.

## 🔍 Diagnostics en cours
- **Erreur "Page Expired"** : Analyse en cours du formulaire entrepreneur (pistes : configuration PHP `post_max_size` ou timeouts de session lors de l'upload de médias volumineux).

## 📂 Fichiers Majeurs Modifiés
- `app/Models/Sae.php` & `app/Models/Form.php`
- `app/Livewire/RegistrationForm.php`
- `app/Filament/Traits/AutresInfosFormTrait.php`
- `app/Enums/` (Nouveaux fichiers)
- Tous les formulaires `Register.php` des différents panels.

---

## [En cours] - 2026-01-23

### Ajouté

- **Harmonisation des pages d'inscription :**
  - Ajout de liens vers la page d'accueil dans les vues d'authentification (`logo_view`) pour permettre aux utilisateurs de revenir à la page d'accueil.
  - Mise à jour de toutes les pages d'inscription du panel Filament (**Partenaire**, **Entrepreneur**, **SAE/Responsable**, et **Coach**) avec des titres, en-têtes (headings) et sous-en-têtes (subheadings) personnalisés et cohérents.
  - Utilisation de `x-filament-panels::page.simple` pour une mise en page épurée et professionnelle des formulaires d'inscription.
  - Intégration de l'action de connexion (`loginAction`) directement dans le sous-en-tête pour faciliter la navigation.

- **Identité Visuelle & UX :**
  - Mise à jour globale des logos dans les vues d'authentification (`logo_view`) pour utiliser le logo "Koworkers" en grand format (200px) pour une meilleure visibilité.
  - Nettoyage des textes redondants dans les en-têtes de logo.
  - Refonte du profil **Partenaire** sur la page de sélection du type de compte (`account-type-selection.tsx`) : 
    - Nouvelle description : "Acteur institutionnel ou privé souhaitant soutenir et monitorer l'écosystème entrepreneurial à travers les SAE."
    - Liste de fonctionnalités actualisée : Suivi des SAE/projets, monitoring des performances, accès aux rapports d'impact et visualisation des livrables.

### Modifié

- **Refactorisation Technique (Authentication) :**
  - Conversion des pages `EntrepreneurRegister`, `CoachRegister` et du composant `RegistrationForm` (SAE) pour étendre la classe `Filament\Auth\Pages\Register`.
  - Harmonisation du `maxContentWidth` à `Width::ScreenTwoExtraLarge` sur toutes les pages d'inscription pour une meilleure exploitation de l'espace écran.
  - Implémentation des méthodes `getTitle()`, `getHeading()` et `getSubheading()` dans les contrôleurs Livewire/Filament pour un contrôle dynamique des textes.
  - Déplacement des slots d'en-tête dans `registration-form.blade.php` pour un meilleur espacement visuel.

### Ajouté

- **Panel Partenaire - Gestion des SAE :**
  - Création d'une vue de consultation riche (`view-page.blade.php`) pour les SAE : design premium avec header dynamique (blurs décoratifs), logo circulaire, badges de certification, et sections structurées pour la Vision, Mission, Objectifs et Services.
  - Ajout de statistiques clés dans la vue SAE (Entrepreneurs, Programmes, Projets accompagnés).
  - Implémentation d'une page dédiée `SaeDocuments` (ManageRelatedRecords) pour la gestion des documents de la structure.
  - Création de `SaeDocumentsTable` : affichage moderne en grille (grid layout) avec icônes intelligentes détectant automatiquement le type de fichier (PDF, Word, Excel, Image) et action de téléchargement sécurisée.
  - Ajout de boutons d'action "Voir les documents" dans la table des SAE et dans l'en-tête de la vue détaillée.

- **Panel Partenaire - Dashboard & Navigation :**
  - Implémentation d'un widget de statistiques globales (`PartenaireStatsOverview`) sur le tableau de bord : affichage du nombre total d'Entrepreneurs, Projets et SAE.
  - Ajout de la ressource `EntrepreneurResource` en lecture seule (List et View) pour permettre aux partenaires de consulter la base des entrepreneurs.
  - Réorganisation de la navigation : création d'un groupe de navigation "Ressources" regroupant les SAE, Projets et Entrepreneurs.
  - Personnalisation de l'identité visuelle : ajout du logo "Koworkers" et mise à jour des icônes de navigation (Briefcase, BuildingOffice2, Users).
  - Configuration de la navigation par groupe dans le `PartenairePanelProvider` (Ressources, Compte).

### Modifié

- **Modèle Sae.php :**
  - Ajout de la relation `documents` (HasMany).
  - Implémentation de l'accesseur `logo_url` pour une récupération simplifiée des logos stockés.
  - Optimisation de la relation `projets` pour le panel partenaire.

- **Panel Partenaire - Améliorations UX :**
  - **Table SAE :** Mise à jour cosmétique avec logos circulaires, affichage de l'université et de l'email avec fonction de copie.
  - **Table Projets :** Mise à jour des actions record pour inclure un lien direct vers la page des livrables du projet.
  - **Gestion des Livrables :** Sécurisation de `LivrableProjetsTable` en masquant les actions de modification/suppression pour le panel partenaire, autorisant uniquement la consultation et le téléchargement.

- **Robustesse et Widgets :**
  - **SAEStatsOverview.php :** Ajout d'une vérification de nullité sur l'association SAE de l'utilisateur pour éviter les erreurs fatales lors de la consultation du dashboard.

## [En cours] - 2026-01-22

### Ajouté

- **Panel Partenaire - Gestion des Projets :**
  - Ajout d'un filtre par SAE dans la table des projets (`ProjetsTable`) pour faciliter la recherche par structure d'accompagnement.
  - Création d'une page personnalisée `ProjetLivrables` (ManageRelatedRecords) pour une visualisation plein écran des documents d'un projet.
  - Implémentation d'un bouton d'action "Voir les livrables" dans l'en-tête de la vue projet.

- **Panel Partenaire - Gestion du Profil (Clusters) :**
  - Création d'un cluster `Profile` pour regrouper les pages de gestion du compte.
  - Mise en place de pages de profil segmentées pour une meilleure ergonomie :
    - `Compte` : Mise à jour des informations de base (Nom, Prénom, Email).
    - `Organisation` : Gestion des infos professionnelles (Entreprise, Poste, Type de partenaire, Secteur, Logo).
    - `AutresInfos` : Gestion des coordonnées détaillées (Téléphone, Site Web, Adresse, Ville, Pays, Code Postal).
    - `MotDePasse` : Changement sécurisé du mot de passe.
  - Création de traits de formulaires dédiés au partenaire : `PartenaireOrganisationFormTrait` et `PartenaireAutresInfosFormTrait`.
  - Ajout du trait d'autorisation `AccessPartenaireResourceTrait`.

### Modifié

- **Refactorisation et Optimisation :**
  - Mise à jour du `CompteFormTrait` pour supporter dynamiquement le modèle `Partenaire` lors de la détection des champs de nom.
  - Correction de l'action de téléchargement des livrables pour pointer vers le disque `public`.
  - Désactivation des actions de création (`CreateAction`) et de suppression (`DeleteAction`) superflues pour le rôle partenaire dans les ressources de projets.

## [En cours] - 2026-01-19

### Ajouté

- **Nouveau panel Partenaire :**
  - Ajout de la valeur `PARTENAIRE = 'partenaire'` dans l'énumération `PanelEnum` pour la gestion du panel partenaire
  - Configuration du workflow de déploiement pour le nouveau panel

- **Amélioration des formulaires d'inscription :**
  - Refonte du formulaire d'inscription entrepreneur avec amélioration de la validation
  - Mise à jour du processus de remplissage de formulaire (`CompleteForm.php`) avec meilleure gestion des erreurs

### Modifié

- **Ressources Filament :**
  - Amélioration de `DemandeAccompagnementsTable` avec meilleure gestion des notifications et des actions
  - Refonte de `DemandeAccompagnementResource` pour une meilleure expérience utilisateur
  - Optimisation de `ProgrammeAccompagnementResource` avec des formulaires plus clairs
  
- **Interface utilisateur Frontend (React/Inertia) :**
  - Amélioration des pages d'authentification (login, register) pour les entrepreneurs, coachs et SAE
  - Refonte de la page de sélection du type de compte (`account-type-selection.tsx`)
  - Optimisation des pages de détails (projets, articles, SAE)
  - Amélioration de la page d'accueil (`welcome.tsx`)
  - Mise à jour du composant Events pour une meilleure affichage
  
- **Formulaire d'inscription général :**
  - Optimisation du composant `RegistrationForm.php` avec meilleure logique de validation

- **Assets et styles :**
  - Mise à jour des fichiers CSS et JavaScript Filament pour une meilleure compatibilité
  - Optimisation des composants Filament (date-time-picker, file-upload, rich-editor, select, textarea)
  - Mise à jour global avec composer update
  
### Correctif

- **Workflow de déploiement :**
  - Correction de la configuration GitHub Actions (`deploy.yml`) pour supporter le nouveau panel partenaire
  - Mise à jour du fichier `.gitignore` pour exclure les fichiers temporaires appropriés

## [En cours] - 2025-12-21

### Ajouté

- **Amélioration de l'intégrité de la base de données :**
  - Ajout de `cascadeOnDelete()` aux clés étrangères dans diverses migrations (`programme_accompagnements`, `sae_type_sae`, `type_livrable_entrepreneurs`, `post_tag`) pour assurer un nettoyage automatique des données liées lors de la suppression d'enregistrements parents.

### Modifié

- **Refonte complète du `CompleteDatabaseSeeder` :**
  - Aligné le seeder avec les modèles et migrations actuels.
  - Correction des erreurs de seeding pour `Participant`, `FormResponse`, `Notation`, `RessourceCour`, `TypeLivrableEntrepreneur` et `LivrableProjet`.
  - Fixation du scoping des types de livrables par SAE pour assurer la cohérence des données générées.
  - Modification de la vue qui affiche les formulaires rempli pour l'affcicher au niveau des demandes d'accompagnement et aussi au niveau des formresponse
  - Ajout donc d'un bouton pour provoquer l'affichage au niveau des formresponse

## [En cours] - 2025-12-20

### Ajouté

- **Aperçu des formulaires dans les demandes d'accompagnement :**
  - Implémentation d'une modal slide-over pour visualiser les réponses aux formulaires directement depuis la table `DemandeAccompagnementsTable`.
  - Création du composant Blade personnalisé `voir_formulaire_rempli.blade.php` pour un affichage dynamique et élégant des questions et réponses.
  - Intégration de la modal avec une largeur complète (`Width::Full`) pour une meilleure lisibilité.

- **Amélioration de la ressource `FormResponse` :**
  - **Tableau des réponses (`FormResponsesTable`) :** Ajout de colonnes descriptives (Formulaire, Entrepreneur, Répondant, Date de soumission, Complet) et de filtres (Formulaire, Statut de complétion).
  - **Vue détaillée (`FormResponseInfolist`) :** Refonte complète de l'Infolist avec des sections structurées pour les informations générales, les détails du répondant (IP, navigateur) et les réponses au formulaire.

### Modifié

- **Optimisation du modèle `Form` :**
  - Ajout de la méthode `getAllFields()` pour extraire et aplatir les champs imbriqués dans les sections.
  - Mise à jour de l'accesseur `$form->fields` et du compteur `fields_count` pour utiliser la liste aplatie des champs.

### Correctif

- **Gestion des structures de formulaires :**
  - Résolution de l'erreur `Undefined array key "id"` lors du formatage des réponses pour les formulaires utilisant des sections.
  - Correction des imports et de la compatibilité des composants `Schema` dans la ressource `FormResponse`.

## [En cours] - 2025-12-18

### Ajouté

- **Vérifications de sécurité dans les vues :**
  - Ajout de vérifications complètes pour les relations manquantes dans `lire_demande_vue.blade.php`
  - Ajout d'un message de fallback pour les demandes sans notation
  - Protection contre les erreurs null pour tous les champs de projet, entrepreneur et notation

### Modifié

- **Optimisation du seeder `CompleteDatabaseSeeder` :**
  - Correction du `seedPostsAndCategories()` : les catégories de posts sont maintenant créées avec un `sae_id` pour chaque SAE
  - Ajout du champ `sae_id` aux posts pour respecter la structure de la table
  - Les tags sont maintenant créés avec `sae_id` et `user_id` pour une meilleure traçabilité
  - Ajout de l'import `EvenementStatusEnum` pour corriger l'utilisation des statuts d'événements
  
- **Amélioration de la vue `lire_demande_vue.blade.php` :**
  - Optimisation du chargement des relations avec eager loading (`load(['entrepreneur.projet', 'notation.demandeAccompagnement'])`)
  - Ajout de l'opérateur null-safe (`??`) sur tous les champs de projet et entrepreneur
  - Remplacement de `@if($var)` par `filled($var)` pour une meilleure détection des champs vides
  - Protection de la section notation avec `@if($notation)` pour éviter les erreurs si aucune notation n'existe
  - Uniformisation des messages pour les champs manquants ("Non renseigné" pour les champs riches, "—" pour les champs simples)

- **Amélioration de la vue `lire_notation.blade.php` :**
  - Ajout de l'opérateur null-safe pour `$notation->actions_correctives`

- **Amélioration de `DemandeAccompagnementsTable.php` :**
  - Le bouton "Voir notation" est maintenant désactivé si aucune notation n'existe pour la demande

- **Implémentation de l'ajout de coach par le responsable SAE :**
  - Création d'un formulaire complet dans `CoachHelper.php` avec 4 sections :
    - Section "Informations Personnelles" (prénom, nom, genre, profession)
    - Section "Coordonnées" (email unique, téléphone, adresse, nationalité, pays de résidence)
    - Section "Sécurité" (mot de passe avec confirmation, min 8 caractères)
    - Section "Paramètres du compte" (compte actif, compte approuvé)
  - Ajout de la logique de création dans `Coachs.php` avec :
    - Attribution automatique du type_user "Coach"
    - Association automatique à la SAE du responsable connecté
    - Email marqué comme vérifié automatiquement
    - Validation complète de tous les champs
  - Amélioration de l'interface utilisateur avec modal large et messages informatifs

- **Audit et correction des widgets du panel SAE :**
  - Scoping de toutes les statistiques au périmètre de la SAE de l'utilisateur connecté dans `SAEStatsOverview.php`.
  - Scoping de la table des entrepreneurs récents dans `RecentEntrepreneursTable.php` pour n'afficher que ceux de la SAE.
  - Scoping des graphiques d'évolution et par secteur dans `EntrepreneursEvolutionChart.php` et `ProjetsSecteurChart.php`.
  - Redesign complet du widget d'actions rapides `AccompagnementQuickActionsWidget.php` (grille responsive, nouvelles icônes et actions).
  - Ajout de nouvelles métriques clés : "Coachs de la SAE" et "Suivis en Cours" pour un meilleur pilotage.
  - Vérification et correction des noms de routes et des colonnes de base de données pour assurer la concordance des données.

### Correctif

- **Database Seeder :** 
  - Correction du bug critique où les catégories de posts étaient créées sans `sae_id`, causant une erreur de contrainte de clé étrangère
  - Résolution des erreurs N+1 queries dans la vue de demande d'accompagnement
  - Correction des erreurs potentielles quand un entrepreneur n'a pas de projet ou qu'une demande n'a pas de notation

- **Dashboard SAE :** Correction d'une erreur critique sur le widget `SAEStatsOverview.php` liée à une relation manquante dans le modèle `AccompagnementActif`.

## [En cours] - 2025-11-15

### Modifié

- **Refactorisation du `CompteFormTrait` :**
  - Les méthodes `getEmailFielBaseOnAuthGuard` et `getNameFielBaseOnAuthGuard` ont été converties de `static` à des méthodes d'instance pour une approche plus orientée objet.
  - La logique de validation de l'unicité de l'email a été améliorée pour être plus robuste et générique, en utilisant `$user->getTable()` au lieu d'une vérification de type d'instance.

## [En cours] - 2025-11-07

### Ajouté

- **Nouveau Tableau de Bord Administrateur :**
  - Mise en place d'un nouveau tableau de bord centralisé pour le panneau d'administration.
  - **Widget de Statistiques Générales (`OverviewStatsWidget`) :** Affiche des métriques clés sur l'ensemble de la plateforme, telles que le nombre total d'entrepreneurs, de coachs, de projets et de SAEs.
  - **Widget d'Actions Rapides (`QuickActionsWidget`) :** Fournit des raccourcis pour les actions courantes comme la création d'un nouvel entrepreneur, d'une SAE ou d'un événement.
  - **Widget d'Activité Récente (`RecentActivityWidget`) :** Affiche un tableau des derniers entrepreneurs inscrits pour un suivi en temps réel.
- **Nouveaux Clusters pour l'organisation des ressources**
  - Ajout des clusters `Accompagnement` et `Projets` dans le panneau d'administration pour une meilleure organisation des ressources.

### Supprimé

- **Nettoyage des Widgets :**
  - Suppression du fichier de test `app/Filament/Admin/Widgets/StatsTest.php`.

### Modifié

- **Widget de Statistiques SAE :**
  - Léger ajustement du widget `SAEStatsOverview.php` avec la mise en commentaire de certaines statistiques.

## [En cours] - 2025-11-07

### Ajouté

- **Gestion des utilisateurs :**
  - Ajout d'un bouton de suppression pour les utilisateurs dans le panneau d'administration.
  - Lors de la suppression d'un utilisateur qui est un coach, toutes ses données liées (projets et opportunités) sont également supprimées.

## [En cours] - 2025-10-31

### Ajouté

- **Tableaux de Bord Améliorés :**
  - **Tableau de Bord Coach :** Ajout d'un sous-titre et de plusieurs widgets pour une vue d'ensemble complète (`CoachGreetingWidget`, `CoachStatsWidget`, `CoachProjectsBySectorChart`, `CoachEntrepreneursTableWidget`).
  - **Tableau de Bord Entrepreneur :** Ajout d'un sous-titre et de widgets d'information (`EntrepreneurGreetingWidget`, `EntrepreneurStatsWidget`, `EntrepreneurCoachInfoWidget`, `EntrepreneurSaeInfoWidget`).
- **Relations et Logique Métier :**
  - **Modèle `Projet` :** Ajout d'une relation `coach()` pour récupérer facilement le coach principal d'un projet.
  - **Modèle `Sae` :** Mise en place d'observateurs pour supprimer automatiquement le logo du stockage lors de la mise à jour ou de la suppression d'une SAE, garantissant la propreté du système de fichiers.

### Modifié

- **Configuration des Panels Filament :**
  - **Performances :** Désactivation du "polling" pour les notifications de la base de données sur les panels `Coach`, `Entrepreneur` et `SAE` afin d'améliorer les performances.
- **Interface Utilisateur (Frontend) :**
  - **Page `all-projects` :** Ajustement de l'overlay sur les images de projet pour un design plus épuré.
  - **Page `sae-detail` :** Amélioration de l'affichage du logo de la SAE en utilisant `object-cover` pour un meilleur ajustement.
  - **Page de sélection du type de compte :** Correction des chemins de connexion et d'inscription pour le profil "Coach", qui pointent désormais vers `/coachs/...`.
- **Routes Web :**
  - Correction des chemins d'accès aux images et logos pour les projets et les SAEs afin d'inclure le préfixe `/storage/`.
- **Configuration du Projet :**
  - **`package-lock.json` :** Le nom du projet a été mis à jour de `IYBA-SEED` à `iybaseedproject` pour une meilleure cohérence.

### Correctif

- **Vue du logo du coach :** Utilisation de l'opérateur nullsafe (`?->`) pour éviter les erreurs lorsqu'un coach n'est pas associé à une SAE.

## [En cours] - 2025-10-17

### Modifications non validées (Uncommitted Changes)

Ces modifications sont présentes dans votre répertoire de travail mais n'ont pas encore été enregistrées dans l'historique du projet.

- **Refactorisation massive de l'interface (Panels Filament) :**
  - D'importantes modifications ont été apportées à de nombreux composants des panels **Admin**, **Coach** et **Entrepreneur**.
  - Les tables, formulaires et pages de ressources telles que `Projets`, `DemandeAccompagnements`, `AccompagnementActifs` et `DocumentsSaes` ont été mises à jour.
  - Le profil du coach et les pages de gestion des entrepreneurs ont également été modifiés.

- **Mise à jour des dépendances :**
  - Les fichiers `composer.json` et `composer.lock` ont été modifiés, indiquant un changement dans les dépendances du projet.
  - Ajout des packages d'export et des themes

- **Reconstruction des assets Front-End :**
  - Les fichiers CSS et JavaScript dans `public/build/assets/` ont été supprimés et régénérés. C'est une opération normale après une mise à jour des dépendances front-end ou une modification des fichiers sources (CSS/JS).
  - Les thèmes CSS des panels `admin`, `entrepreneur` et `saes` ont été directement modifiés.

### Dernières modifications validées (Commits du 14-15 Octobre 2025)

- **Fonctionnalités et Améliorations :**
  - **Gestion Multi-SAE :** Amélioration de la gestion des articles de blog et des activités pour les environnements multi-SAE. Il est maintenant possible de lier un article à une SAE spécifique. Coté Admin
  - **Authentification Administrateur :** Mise en place d'un système d'authentification complet pour le panel d'administration, côté admin.
  - **Refactorisation Majeure :** D'importantes ressources ont été refactorisées pour améliorer la maintenabilité et les performances (notamment via `deferLoading()`).
  - **Téléversement de Fichiers :** La logique de téléversement des fichiers a été centralisée et améliorée, avec une meilleure gestion des erreurs pour l'utilisateur.

- **Correctifs :**
  - Correction d'un bug qui empêchait un projet d'être correctement attaché à un programme lors de l'acceptation d'une demande.
  - Correction d'un bug d'attribution multiple de coach à un même projet.
  - Correction d'une faute de frappe mineure.
  - Le code a été temporairement ajusté pour s'aligner avec la version en production.

## [Non publié] - 2025-10-15

### Ajouté

- **Compteur de Projets :** Un compteur affichant le nombre de projets associés est désormais visible dans les listes des programmes d'accompagnement.
- **Association des Activités aux SAEs :**
    - Il est maintenant possible de lier une activité à une SAE lors de sa création.
    - Le nom de la SAE est affiché dans la liste des activités.

### Modifié

- **Formulaire de Création d'Article :** Une notification d'avertissement apparaît si l'on tente de téléverser une image avant d'avoir sélectionné une SAE, améliorant l'expérience utilisateur.

### Correctif

- **Demandes d'Accompagnement :** Correction d'un bug qui empêchait un projet d'être correctement ajouté à un programme d'accompagnement lors de l'acceptation d'une demande.

## [Non publié] - 2025-10-15

### Ajouté

- **Relation entre Articles et SAEs :**
    - Définition de la relation Eloquent entre les modèles `Post` et `Sae`. Un article appartient désormais à une SAE, et une SAE peut avoir plusieurs articles.

## [Non publié] - 2025-10-15

### Ajouté

- **Gestion Multi-SAE pour les Articles de Blog :**
    - Dans le formulaire de création d'article, il est désormais possible de sélectionner une SAE.
    - Les catégories et les tags sont filtrés dynamiquement en fonction de la SAE choisie.
    - Le chemin de téléversement des images est maintenant basé sur la SAE sélectionnée.

### Modifié

- **Génération du Slug d'Article :** La génération du slug à partir du titre se fait maintenant directement côté client pour une meilleure réactivité.

### Correctif

- **Attribution des Coachs aux Projets :** Le bouton pour attribuer un coach à un projet est maintenant désactivé si un coach est déjà assigné, afin d'éviter les attributions multiples.
## [Non publié] - 2025-10-15

### Ajouté

- **Système d'authentification pour les administrateurs :**
    - Ajout du crud de type sae et corrextion des page de cration d'admin et de type sae
- **Documentation :**
    - Mise à jour du fichier `changelog.md` pour inclure un résumé détaillé des modifications récentes.

## [Non publié] - 2025-10-15

### Ajouté

- **Authentification Administrateur :**
    - Mise en place d'un système d'authentification complet pour les administrateurs, incluant un modèle `Admin`, une migration, une factory, et un guard `admin`.
    - Ajout d'un formulaire d'inscription pour les administrateurs (`AdminRegistrationForm`).
    - Ajout d'une route pour créer un administrateur par défaut (`seed_admin`).
- **Nouvelles Ressources Filament :**
    - Ajout de la ressource `TypeLivrableEntrepreneurResource` pour la gestion des types de livrables des entrepreneurs.
- **Améliorations des Ressources Existantes :**
    - Ajout d'une page de détail des livrables pour un projet (`DetailLivrablesProjet`).

### Modifié

- **Performances :**
    - Ajout de `deferLoading()` à de nombreuses tables Filament pour améliorer les temps de chargement.
- **Refactorisation des Ressources Filament :**
    - **`DemandeAccompagnements`, `DocumentsSaes`, `ProgrammeAccompagnements`, `TypeDocumentSaes` :** Refactorisation majeure avec des formulaires et des infolistes plus détaillés et mieux structurés.
    - **`LivrableProjets` :** La vue tabulaire a été transformée en une grille de dossiers pour une meilleure visualisation.
    - **`Cours` & `RessourceCours` :** Amélioration de l'interface utilisateur pour la gestion des ressources de cours.
- **Modèles Eloquent :**
    - **`DocumentsSae` :** La relation `type_de_document` a été renommée en `typeDocumentSae` pour plus de clarté.
    - **`RessourceCour` :** Ajout d'un accesseur pour le chemin de la ressource.
    - **`Sae` :** Ajout de la relation `typeDocuments`.
    - **`TypeDocumentSae` :** Ajout de la relation `sae`.
- **Interface Utilisateur :**
    - **`AppServiceProvider` :** Enregistre maintenant un chargeur global et un composant pour afficher le type d'utilisateur dans le menu utilisateur.
    - **`CompteFormTrait` :** Mis à jour pour prendre en charge le modèle `Admin`.
    - **`RegistrationForm` :** Nettoyage et refactorisation du code.
    - **`type_user.blade.php` :** Amélioration pour afficher le type d'utilisateur pour tous les guards d'authentification.

### Supprimé

- **Ressources Filament :**
    - Suppression des ressources `PostCategoryResource` et `PostResource` qui ne sont plus utilisées.


## [Non publié] - 2025-10-14

### feat: Refactorisation du téléversement de fichiers et amélioration de l'UX

#### ✨ Améliorations et Nouvelles Fonctionnalités

- **Refactorisation de l'Upload de Fichiers :**
  - Introduction d'une nouvelle classe `GlobalFunctions` (`app/Helper/GlobalFunctions.php`) pour centraliser la logique de génération des chemins de sauvegarde pour les livrables des entrepreneurs.
  - Ajout d'une méthode `getFileUploadComponent` dans le helper `CompoenentHelper` pour standardiser et réutiliser le composant `FileUpload` de Filament à travers l'application.
  - Mise à jour des formulaires de soumission de livrables (`ProjetsTable.php` et `LivrableProjetForm.php`) pour utiliser ces nouveaux helpers, réduisant ainsi la duplication de code et améliorant la maintenabilité.

- **Amélioration du Téléchargement des Fichiers :**
  - L'action de téléchargement des livrables utilise désormais `Storage::download()` pour plus de simplicité et de cohérence, remplaçant les anciennes méthodes (`temporaryUrl` ou `disk()->download()`).

- **Expérience Utilisateur (UX) :**
  - Lors de la soumission d'un livrable, si aucun fichier n'est attaché, une notification d'erreur claire est maintenant affichée à l'utilisateur et le formulaire reste ouvert pour permettre une nouvelle tentative.

#### 🧹 Nettoyage et Qualité du Code

- **Nettoyage du Code :**
  - Suppression de nombreuses déclarations `use` inutilisées à travers plusieurs fichiers (`DataGroup.php`, `Entrepreneurs.php`, `DataGroupDetailProjet.php`).
  - Harmonisation du style de code, incluant la correction de l'indentation et l'utilisation de guillemets simples pour les chaînes de caractères.
  - Suppression de code commenté qui n'était plus pertinent.


### Modification du registerform pour les SAEs

L'ancienne fonctionnement ne prennait pas en compte les responsables qui s'inscrivent en choisisant une sae dejà disponible. Correction en ajoutant cette partie.


## [Non publié] - 2025-10-14

### Ajout de nouvelles fonctionnalités majeures

Cette mise à jour introduit plusieurs nouvelles fonctionnalités majeures visant à enrichir la plateforme, notamment un système de blog complet, la gestion d'événements et un profil utilisateur amélioré.

### Ajouté

-   **Fonctionnalité de Blog :**
    -   Mise en place d'un nouveau cluster "Blog" dans le panneau d'administration.
    -   Ajout des ressources pour la gestion des **Articles** (`Posts`), des **Catégories d'articles** (`PostCategories`), et des **Tags**.
    -   Création des actions, formulaires, tables et pages nécessaires pour une gestion complète du contenu du blog.
    -   Ajout des migrations de base de données pour les `tags` et la table de liaison `post_tag`.

-   **Gestion d'Événements :**
    -   Introduction d'un nouveau cluster "Événement" pour la gestion des événements.
    -   Ajout des ressources pour les **Événements**, **Activités** et **Participants**.

-   **Profil Utilisateur :**
    -   Création d'un nouveau cluster "Profil" dans le panneau d'administration, offrant des pages pour la gestion du compte, du mot de passe et d'autres informations.

-   **Actions et Services :**
    -   Ajout de `Create/Update` Actions pour les `Activites`, `PostCategories` et `Tags` pour encapsuler la logique métier.
    -   Création d'un `AuthServices` pour gérer la logique d'authentification.

### Modifié

-   **Intégration et Raffinement :**
    -   De nombreuses ressources et pages existantes ont été modifiées pour intégrer ces nouvelles fonctionnalités de manière transparente.
    -   Les fournisseurs de panels (`AdminPanelProvider`, `CoachsPanelProvider`, `SaesPanelProvider`) ont été mis à jour pour inclure les nouvelles ressources et clusters.
-   **Routes :** Le fichier `routes/web.php` a été modifié pour accommoder les nouvelles fonctionnalités.

### Supprimé

-   Le fichier `resources/images/logo.png` a été supprimé du projet.

## [Non publié] - 2025-10-13

### Refactorisation Majeure & Améliorations

Cette mise à jour apporte une refactorisation significative de plusieurs ressources clés de l'application, ainsi que des améliorations majeures de l'interface utilisateur et des fonctionnalités.

### Supprimé

-   **Ressource `BusinessPlan` :** L'ensemble de la fonctionnalité de gestion des business plans a été supprimé, y compris les ressources, pages, schémas et tables associés.

### Modifié

-   **Gestion des Utilisateurs (`UserResource`) :**
    -   **Vue détaillée (`UserInfolist`) :** Refonte complète pour offrir une vue à 360 degrés du profil utilisateur, incluant les informations personnelles, le statut du compte, le rôle, et les statistiques d'activité.
    -   **Tableau des utilisateurs (`UsersTable`) :**
        -   Amélioration de l'affichage avec des colonnes plus claires, des badges et des icônes.
        -   Ajout de filtres avancés par type d'utilisateur, SAE, statut, profession, etc.
        -   Introduction d'actions rapides pour **activer/désactiver**, **approuver/désapprouver** et **suspendre** les comptes utilisateurs directement depuis la table.
    -   Nettoyage du code en supprimant `AccessResourceTrait` et la gestion de la suppression douce (`SoftDeletingScope`).

-   **Gestion des Projets (`ProjetResource`) :**
    -   **Vue détaillée (`ProjetInfolist`) :** Refonte majeure pour une présentation structurée du projet, incluant les informations générales, les visuels (logo et affiche), les détails de l'entrepreneur, et l'état d'avancement.
    -   **Tableau des projets (`ProjetsTable`) :**
        -   Amélioration de l'affichage avec des colonnes mieux organisées, des badges de couleur pour les statuts, et une meilleure mise en forme des données.
        -   Ajout de **groupements** par domaine, étape, niveau d'accompagnement, et statut de financement.
        -   Ajout de filtres avancés, notamment sur les montants levés.
    -   **Formulaires (`ProjetForm`) :**
        -   La logique de création et d'édition de projet a été rendue modulaire et réutilisable.
        -   La gestion des téléversements de fichiers (logo, affiche) est maintenant consciente du contexte (création, édition) et du rôle de l'utilisateur (admin, coach, entrepreneur) pour un stockage plus organisé.
    -   **Liste des projets (`ListProjets`) :** Ajout d'onglets de filtrage rapide par étape de projet (Idéation, Validation, etc.) avec des requêtes optimisées pour de meilleures performances.

-   **Gestion des Entrepreneurs (`EntrepreneurResource`) :**
    -   **Vue détaillée (`EntrepreneurInfolist`) :** Refonte de l'affichage pour une présentation plus riche et structurée des informations de l'entrepreneur.
    -   **Tableau des entrepreneurs (`EntrepreneursTable`) :**
        -   Ajout de groupes de colonnes pour une meilleure lisibilité.
        -   Affichage des logos du SAE et du projet.
        -   Groupement par défaut par SAE.

-   **Gestion des SAEs (`SaeResource`) :**
    -   **Vue détaillée (`SaeInfolist`) :** Amélioration significative de la page de détails pour inclure des statistiques clés (nombre d'entrepreneurs, projets actifs, montants levés).

-   **Modèles Eloquent :**
    -   **`Projet` :**
        -   Ajout des accesseurs `logo_url` and `affiche_url` pour un accès simplifié aux URLs des fichiers.
        -   Mise en place d'un observateur pour **supprimer automatiquement les anciens fichiers** du stockage lors de la mise à jour ou de la suppression d'un projet, garantissant ainsi la propreté du système de fichiers.
    -   **`Entrepreneur` :** L'attribut `nom_complet` utilise maintenant un `_` comme séparateur pour une meilleure cohérence dans le nommage des fichiers.

-   **Vues et Composants :**
    -   **`projet_table_vue.blade.php` :** Utilise maintenant les nouveaux accesseurs `logo_url` et `affiche_url`.
    -   **`LivrableProjets` :** Amélioration de la logique de téléchargement et de suppression des livrables.

# Journal des modifications

## [Non publié] - 2025-10-11

### Ajouté
- **Route pour créer un admin:** Ajout d'une route `seed_admin` pour faciliter la création d'un utilisateur administrateur.
- **Pages d'erreur personnalisées:** Ajout de vues pour les erreurs 403, 404 et 500.

### Modifié
- **Contrôle d'accès:** Remplacement de `AccessResourceTrait` par `AccessEntrepreneurResourceTrait` pour un contrôle plus fin des accès au panel Entrepreneur.
- **Modèle User:** Ajout de plusieurs méthodes utilitaires (`isAdmin`, `isCoach`, `isApproved`, etc.) pour simplifier la logique liée aux rôles et statuts des utilisateurs.
- **Panels Filament:**
    - **Coachs:** Affichage du type d'utilisateur dans le menu.
    - **SAEs:** Affichage conditionnel du composant "Type Sae" dans la barre de navigation.
- **Composants d'interface:**
    - Mise à jour de `TypeSaeComponent` pour un affichage conditionnel.
    - Activation du composant `type_user.blade.php` pour afficher le type d'utilisateur.
- **Documentation:** Mise à jour du fichier `readme2.md`.

**Message de commit associé :**
**Titre :** `feat: Enhanced access control, user roles, and UI improvements`

**Description :**
```
This commit introduces several improvements to the application:

- **Refactored Access Control:** Implemented a more specific `AccessEntrepreneurResourceTrait` for better access control in the Entrepreneur panel.
- **Enhanced User Model:** Added helper methods to the `User` model to easily check user roles and status (e-g, `isAdmin()`, `isCoach()`, `isApproved()`).
- **Improved UI:**
    - Display user type in the coach panel.
    - Conditionally render the "Type Sae" component based on the user's panel.
    - Added custom error pages for a better user experience.
- **Admin Seeder:** Added a new route to easily seed an admin user in new environments.
```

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