# Données Collectées et Gestion des Livrables

Ce document présente la structure des données collectées par les Structures d'Accompagnement (S.A.E.) sur la plateforme, ainsi que les règles régissant la soumission, la notation et la validation des livrables requis pour progresser dans les parcours d'accompagnement.

---

## 1. Données Collectées sur les Entrepreneurs et leurs Projets

Les S.A.E. collectent des informations à deux niveaux principaux afin de dresser un profil complet de l'entrepreneur et de suivre l'évolution de son entreprise/projet.

### A. Données sur l'Entrepreneur (Profil & Parcours)
* **Identité & Contact** : Nom, Prénom, Genre, E-mail, Téléphone, Adresse, Pays de résidence, Nationalité.
* **Profil Académique & Professionnel** :
  - Profession actuelle et statut professionnel (ex: étudiant, chercheur d'emploi, etc.).
  - Niveau d'étude et domaine de spécialisation académique.
* **Profil Personnel & Motivationnel** :
  - Passions et centres d'intérêt.
  - Réalisations personnelles majeures.
  - Motivations pour entreprendre et mener à bien le projet.
  - Plus grande faiblesse identifiée par l'entrepreneur lui-même.

### B. Données sur le Projet (l'Entreprise)
* **Présentation Générale** : Nom du projet/entreprise, logo officiel, affiche/visuel de présentation, résumé et pitch de l'activité.
* **Modèle d'Affaires & Alignement** :
  - Problématique ciblée.
  - Présentation détaillée du produit ou du service proposé.
  - Segments de clientèle ciblés et proposition de valeur.
  - Domaine d'activité (secteur du projet).
  - Objectifs de Développement Durable (ODD) visés.
* **Indicateurs d'Avancement & Financiers** :
  - Niveau d'accompagnement actuel (Pré-incubation, Incubation, Accélération, Financement).
  - Prochaines étapes planifiées.
  - Levées de fonds réalisées (montant levé et montant investi).
  - Réalisations concrètes et blocages rencontrés.

---

## 2. Cycle de Validation des Livrables et Progression

La progression d'un projet d'un niveau d'accompagnement à un autre (ex: passage de la *Pré-incubation* à l'*Incubation*) est structurée et rigoureuse. Elle s'appuie sur la validation de livrables obligatoires définis par les S.A.E.

```mermaid
graph TD
    A[Définition des Livrables par la SAE] --> B[Dépôt du Livrable par l'Entrepreneur]
    B --> C[Évaluation par le Coach / la SAE]
    C --> D{Note >= Note de validation ?}
    D -- Oui --> E[Livrable Validé]
    D -- Non --> F[Retour au Livrable / Amélioration requise]
    F --> B
    E --> G{Tous livrables obligatoires validés ?}
    G -- Oui --> H[Déblocage du Niveau Suivant]
    G -- Non --> B
```

### A. Paramétrage des Livrables par la S.A.E.
Chaque S.A.E. a la possibilité de configurer des types de livrables spécifiques pour chaque étape de son programme d'accompagnement. Ces livrables sont soumis aux règles suivantes :
1. **Caractère Obligatoire** : La S.A.E. définit si un livrable est obligatoire (`est_obligatoire = true`) pour le passage au niveau supérieur.
2. **Barème et Validation** : La S.A.E. définit pour chaque livrable :
   - Une **note maximale** (`note_max`).
   - Une **note minimale de validation** (`note_min_validation`).

### B. Évaluation et Conditions de Passage
Pour qu'un entrepreneur puisse faire passer son projet au niveau supérieur :
* **Validation de tous les livrables obligatoires** du niveau en cours.
* Pour chaque livrable obligatoire, le statut doit être défini sur **"Valide"** par l'évaluateur et la note attribuée doit être **supérieure ou égale à la note minimale de validation** configurée par la S.A.E.

### C. Gestion des Insuffisances (Retour sur Livrable)
* Si un livrable reçoit une note inférieure à la note minimale requise, ou s'il est marqué comme non-validé, le passage au niveau supérieur reste bloqué.
* **L'entrepreneur doit obligatoirement retravailler sur son livrable** et le soumettre à nouveau ultérieurement afin d'atteindre les critères de qualité exigés par la structure d'accompagnement.

---

## 3. Données Synthétisées sur le Dashboard de la S.A.E.

Le tableau de bord de la S.A.E. consolide et présente les données opérationnelles clés sous forme d'indicateurs de performance et de graphiques d'analyse :

### A. Indicateurs Métriques Principaux
* **Performance Globale** :
  - **Nombre total d'entrepreneurs** accompagnés et rattachés à la structure.
  - **Nombre total de projets** créés par les entrepreneurs de la structure.
* **Activité Mensuelle (30 derniers jours)** :
  - **Nouveaux entrepreneurs** inscrits dans la période.
  - **Nouveaux projets** créés et soumis dans la période.
* **Activité et Ressources Humaines** :
  - **Demandes d'accompagnement en attente** : Candidatures reçues à examiner.
  - **Programmes actifs** : Cohortes d'accompagnement en cours de déroulement.
  - **Coachs actifs** de la S.A.E. impliqués dans le suivi.
  - **Accompagnements en cours** : Suivis opérationnels actifs.

### B. Analyses Graphiques
* **Répartition sectorielle** : Graphique présentant la part de projets par domaine / secteur d'activité.
* **Évolution de la cohorte** : Graphique temporel de la croissance du nombre d'entrepreneurs accompagnés.

---

## 4. Parcours Client (User Journey) de l'Entrepreneur

Le cheminement type d'un entrepreneur sur la plateforme suit les étapes suivantes :

```mermaid
graph LR
    A[1. Inscription] --> B[2. Création Projet]
    B --> C[3. Demande d'Adhésion]
    C --> D[4. Approbation SAE]
    D --> E[5. Cohorte & Attribution Coach]
    E --> F[6. Formation & Livrables]
    F --> G[7. Progression de Niveau]
```

1. **Inscription** : L'entrepreneur crée son compte utilisateur et renseigne son profil complet (informations académiques, personnelles et professionnelles).
2. **Création du Projet** : Il renseigne la fiche détaillée de son projet (pitch, problématique, proposition de valeur, secteur d'activité, etc.).
3. **Demande d'Adhésion** : Il postule auprès d'une S.A.E. et remplit un formulaire de demande d'accompagnement (si requis).
4. **Approbation S.A.E.** : La S.A.E. étudie le dossier et valide l'adhésion de l'entrepreneur (manuellement ou via l'approbation groupée).
5. **Intégration d'un Programme** : Le projet est rattaché à une cohorte/programme d'accompagnement actif, et un coach principal (ainsi que d'éventuels coachs secondaires d'autres S.A.E.) lui est assigné.
6. **Formation et Dépôt de Livrables** :
   - L'entrepreneur accède aux ressources pédagogiques de l'Académie de l'Entrepreneur.
   - Il soumet les livrables requis pour son étape actuelle.
   - Il reçoit des notes et du feedback constructif de son coach.
7. **Progression de Niveau** : Après validation de l'intégralité des livrables obligatoires du niveau en cours (note >= note minimale), le projet progresse au niveau supérieur (ex: de Pré-incubation à Incubation).

