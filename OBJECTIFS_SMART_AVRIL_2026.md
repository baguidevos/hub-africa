# 3 Objectifs SMART — Avril 2026
**Projet : HUB-AFRICA (IYBA-SEED) — Plateforme multi-panel de gestion entrepreneuriale**

---

## 🎯 Objectif 1 : Améliorer le workflow d'inscription des entrepreneurs

### Spécifique (QUOI, COMMENT, AVEC QUI)
Refondre le parcours d'inscription des entrepreneurs pour le rendre plus fluide et cohérent en :
- **Supprimant la création de projet lors de l'inscription** : le formulaire d'inscription ne contiendra plus les champs liés au projet (nom du projet, domaine, logo, affiche, etc.). Le projet ne sera créé qu'une fois l'entrepreneur connecté à la plateforme, via une étape dédiée dans son panel.
- **Supprimant le champ "SAE de provenance"** : ce champ sera retiré du formulaire d'inscription pour simplifier le parcours. L'entrepreneur choisira la SAE à laquelle il souhaite adresser sa demande uniquement lorsqu'il soumettra une demande d'accompagnement, après avoir créé son projet.

**Comment :**
- Modification du formulaire d'inscription entrepreneur (`EntrepreneurRegister.php` dans `app/Filament/Entrepreneur/Auth/`)
- Adaptation du modèle `Entrepreneur` et de la migration associée pour rendre les champs projet optionnels ou les déplacer
- Création d'une page dédiée à la création de projet dans le panel Entrepreneur (`app/Filament/Entrepreneur/Pages/`)
- Mise à jour du flux utilisateur : Inscription → Connexion → Création du projet → Soumission de demande d'accompagnement → Choix de la SAE
- **Qui :** Développeur backend (Laravel/Filament) + développeur frontend (React/Inertia pour les pages publiques) (Les deux Stagiaires en dev, leur premier rôle serait de comprendre le projet avant toute interventions)

### Mesurable (indicateurs chiffrés)
- **1 formulaire d'inscription allégé** : réduction du nombre de champs d'au moins **30 %** (est. 8-10 champs supprimés ou déplacés)
- **1 page dédiée** "Créer mon projet" dans le panel Entrepreneur
- **0 erreur d'inscription** liée aux champs projet supprimés (testé avec données valides et invalides)
- **Temps de remplissage** du formulaire d'inscription réduit de **50 %** (mesuré par test utilisateur : objectif < 3 minutes)
- **Taux de complétion** de l'inscription : ≥ **95 %** (les utilisateurs qui commencent l'inscription la terminent)

### Atteignable
Le formulaire d'inscription existe déjà et est bien structuré. Il s'agit de retirer des champs, d'en déplacer d'autres vers une page dédiée, et d'adapter les validations côté backend. Les composants de création de projet existent déjà dans le panel Entrepreneur, il suffit de les réorganiser dans le flux utilisateur.

### Réaliste
La mission de HUB-AFRICA est de faciliter l'accompagnement des entrepreneurs africains. Un parcours d'inscription simplifié réduit l'abandon et encourage l'adoption de la plateforme. Séparer l'inscription de la création de projet donne aussi plus de flexibilité à l'entrepreneur, qui peut d'abord découvrir la plateforme avant de soumettre son projet.

### Temporel
- **Début :** Lundi 6 avril 2026
- **Fin :** Vendredi 11 avril 2026
- **Jalon intermédiaire :** Formulaire d'inscription modifié pour le 8 avril ; page de création de projet et flux complet validés pour le 11 avril

---

## 🎯 Objectif 2 : Améliorer et revoir les statistiques de tous les panels et faire les mises à jour des dépendances

### Spécifique (QUOI, COMMENT, AVEC QUI)
Revoir l'ensemble des tableaux de bord (dashboards) de tous les panels pour fournir des **KPIs pertinents, visuels et actualisés**, puis mettre à jour toutes les dépendances du projet pour garantir sécurité, performance et maintenabilité.

**Partie A — Statistiques des panels :**
- **Panel SAE :** Refonte des KPIs (nombre d'entrepreneurs actifs, demandes en attente, coachs assignés, taux de validation des livrables, projets par niveau d'accompagnement, levées de fonds totales)
- **Panel Coach :** Vue d'ensemble des projets suivis, livrables en attente d'évaluation, entrepreneurs accompagnés, taux de retour des évaluations
- **Panel Entrepreneur :** Progression dans le programme, livrables validés/en attente, prochains cours disponibles, statut de la demande d'accompagnement
- **Panel Admin :** Vue globale (nombre total de SAEs, entrepreneurs, coachs, projets actifs, événements à venir, articles publiés)
- **Panel Partenaire :** KPIs macro (statistiques globales de la plateforme, rapports exportables)

**Comment :**
- Refactorisation des widgets de statistiques dans chaque panel (`app/Filament/*/Widgets/`)
- Optimisation des requêtes SQL (eager loading, caching avec Redis si disponible)
- Ajout de graphiques avec Chart.js pour la visualisation des tendances
- Création de widgets personnalisés avec des indicateurs de performance clairs (badges colorés, barres de progression, sparklines)

**Partie B — Mises à jour des dépendances :**
- Mise à jour de **Laravel** (vérifier la dernière version stable de Laravel 12)
- Mise à jour de **Filament** vers la dernière version 4.x
- Mise à jour de **React, Inertia.js, Tailwind CSS, Vite** côté frontend
- Mise à jour de **Composer** (`composer update`) et **NPM** (`npm update`)
- Vérification de la compatibilité de tous les packages tiers (`ymsoft/filament-money`, `filament-export`, etc.)
- Exécution des tests après chaque mise à jour majeure

### Mesurable (indicateurs chiffrés)
- **5 panels** avec des dashboards refactorisés et fonctionnels
- **Au moins 4 widgets KPI** par panel (minimum 20 widgets au total)
- **Temps de chargement** de chaque dashboard < **2 secondes** (mesuré avec Laravel Debugbar)
- **100 % des dépendances** mises à jour vers leurs dernières versions stables (vérifié via `composer outdated` et `npm outdated`)
- **0 vulnérabilité critique** détectée (vérifié via `npm audit` et `composer audit`)
- **Taux de réussite des tests** : ≥ **90 %** après les mises à jour

### Atteignable
Les widgets existent déjà dans chaque panel (`EntrepreneurStatsWidget`, `CoachStatsWidget`, `OverviewStatsWidget`, etc.). Il s'agit de les enrichir, d'optimiser les requêtes et d'ajouter des visualisations. Les mises à jour de dépendances sont une tâche routine pour tout projet Laravel, et le projet utilise déjà des versions récentes.

### Réaliste
Des dashboards informatifs sont essentiels pour chaque acteur de l'écosystème entrepreneurial :
- Les **SAEs** doivent piloter leur activité et suivre leurs entrepreneurs.
- Les **coachs** doivent prioriser leurs évaluations.
- Les **entrepreneurs** doivent visualiser leur progression.
- Les **admins** doivent superviser la plateforme.
- Les **partenaires** doivent exporter des rapports.

Les mises à jour de dépendances garantissent la sécurité et la pérennité technique du projet.

### Temporel
- **Début :** Lundi 13 avril 2026
- **Fin :** Vendredi 24 avril 2026
- **Jalon intermédiaire :** Statistiques des panels SAE et Entrepreneur revues pour le 17 avril ; tous les dashboards + dépendances à jour pour le 24 avril

---

## 🎯 Objectif 3 : Faire le branding de l'app et créer des pages Facebook et LinkedIn pour faire des publications et faciliter l'adoption

### Spécifique (QUOI, COMMENT, AVEC QUI)
Construire l'**identité visuelle de HUB-AFRICA** et lancer une **présence sur les réseaux sociaux** pour amorcer l'acquisition d'utilisateurs et renforcer la crédibilité de la plateforme.

**Partie A — Branding de l'application :**
- Créer une **charte graphique complète** : logo principal, variantes (monochrome, favicon, version sombre), palette de couleurs officielle (vert `#9AE600`, orange `#F9B104` et couleurs complémentaires), typographies (DM Sans, Plus Jakarta Sans, Poppins), guidelines d'utilisation des éléments visuels
- Appliquer le branding sur **tous les panels Filament** : personnalisation des thèmes (`app/Filament/*/Resources/css/`), logos dans les barres latérales, favicons, pages d'authentification personnalisées
- Créer des **templates visuels** réutilisables : bannières pour réseaux sociaux, visuels de publication, signatures email, en-têtes de documents

**Partie B — Création des pages sociales :**
- Créer une **page Facebook** "HUB-AFRICA" avec : photo de couverture, description de la plateforme, lien vers le site, informations de contact, premier post de lancement
- Créer une **page LinkedIn** "HUB-AFRICA" avec : bannière professionnelle, description de la mission, secteur d'activité, lien vers le site, premier post de lancement
- Rédiger un **calendrier éditorial** pour le premier mois avec au moins **8 publications** (2 par semaine) couvrant :
  - Publication de lancement de la plateforme
  - Présentation de la mission et de la vision
  - Témoignages ou portraits d'entrepreneurs
  - Conseils entreprenariaux
  - Événements à venir
  - Statistiques ou infographies sur l'entrepreneuriat en Afrique

**Comment :**
- Utilisation d'outils de design comme **Figma** ou **Canva** pour les créations graphiques
- Mise à jour des fichiers CSS de chaque panel Filament pour appliquer les couleurs et le logo
- Création des pages Facebook et LinkedIn via les comptes officiels
- Rédaction des publications dans un document de planification (Google Sheets ou Notion)
- **Qui :** Designer UI/UX + Community Manager (ou une seule personne polyvalente) (Monsieur Wullfran ou Monsieur Claudio + Le communicant en stage)

### Mesurable (indicateurs chiffrés)
- **1 charte graphique** documentée dans un fichier `BRANDING_GUIDE.md` (ou PDF)
- **1 logo** finalisé avec au moins **3 variantes** (principal, monochrome, favicon)
- **5 panels** avec le branding appliqué (cohérence visuelle totale)
- **2 pages sociales** créées et actives (Facebook + LinkedIn)
- **Au moins 8 publications** programmées ou publiées dans le mois
- **Objectif d'audience :** ≥ **100 abonnés** combinés (Facebook + LinkedIn) à fin avril
- **Taux d'engagement** moyen : ≥ **5 %** (likes, commentaires, partages par publication)

### Atteignable
Les couleurs de base existent déjà (`#9AE600` et `#F9B104`) et sont définies dans les thèmes Filament. Les polices sont déjà importées. Il s'agit de les consolider en une charte cohérente et de les appliquer uniformément. La création de pages Facebook et LinkedIn est gratuite et rapide. Les publications peuvent être rédigées à l'avance et planifiées.

### Réaliste
La mission de HUB-AFRICA est de connecter et d'accompagner les entrepreneurs africains. Sans visibilité et sans identité de marque forte, la plateforme ne peut pas attirer les entrepreneurs, les coachs ou les structures d'appui. Le branding et la présence sur les réseaux sociaux sont des **leviers d'adoption indispensables** pour toute plateforme digitale en phase de lancement.

### Temporel
- **Début :** Lundi 6 avril 2026
- **Fin :** Vendredi 30 avril 2026
- **Jalon intermédiaire :**
  - Charte graphique + branding appliqué aux panels pour le **17 avril**
  - Pages Facebook et LinkedIn créées pour le **20 avril**
  - 8 publications rédigées et au moins 4 publiées pour le **30 avril**

---

## 📊 Récapitulatif visuel

| Objectif | Période | Livrables clés | Indicateur de succès |
|----------|---------|----------------|---------------------|
| **1. Workflow inscription** | 6–11 avril | Formulaire allégé, page création projet, flux refactoré | Formulaire < 3 min, 0 erreur, complétion ≥ 95 % |
| **2. Stats + Dépendances** | 13–24 avril | 5 dashboards refactorisés, 20+ widgets, deps à jour | Dashboard < 2s, 0 vulnérabilité, tests ≥ 90 % |
| **3. Branding + Réseaux sociaux** | 6–30 avril | Charte graphique, logo, 2 pages sociales, 8 publications | ≥ 100 abonnés, engagement ≥ 5 % |

---

## 🗓️ Chronologie globale du mois

```
Semaine 1 (6-11 avril)   : Début Objectif 1 — Workflow inscription
                           Début Objectif 3 — Charte graphique + branding

Semaine 2 (13-17 avril)  : Début Objectif 2 — Stats panels + deps
                           Fin Objectif 1 si nécessaire
                           Fin branding appliqué aux panels

Semaine 3 (20-24 avril)  : Fin Objectif 2 — Stats + dépendances
                           Lancement pages Facebook + LinkedIn
                           Premières publications

Semaine 4 (27-30 avril)  : Suite publications réseaux sociaux
                           Suivi des KPIs sociaux (abonnés, engagement)
                           Bilan mensuel des 3 objectifs
```

---

## 🔗 Dépendances entre objectifs

```
Objectif 1 (Workflow) ──────────────────────┐
                                            ├──→ Aucun blocage direct, travail en parallèle possible
Objectif 2 (Stats + Deps) ─────────────────┤
                                            ├──→ Le branding (Obj. 3) peut s'appliquer aux dashboards (Obj. 2)
Objectif 3 (Branding + Réseaux) ───────────┘     pour une cohérence visuelle globale
```

---

*Document rédigé le 8 avril 2026*
*Projet : HUB-AFRICA*
*Stack : Laravel 12 + Filament 4 + React/Inertia.js + Tailwind CSS*
