# Documentation du Panel Entrepreneur

Ce document décrit le fonctionnement et l'utilisation du panel entrepreneur de l'application.

## Accès au Panel Entrepreneur

L'accès au panel entrepreneur est réservé aux utilisateurs authentifiés avec le guard `entrepreneur`. Les utilisateurs de ce panel sont gérés par le modèle `Entrepreneur`.

## Tableau de Bord

Le tableau de bord de l'entrepreneur est la page d'accueil après la connexion. Actuellement, il ne contient aucun widget spécifique.

## Structure de la Navigation

Le panel entrepreneur est organisé en plusieurs groupes de navigation.

- **[PROJET](#projet)**: Gestion du projet de l'entrepreneur.
- **[FORMATION](#formation)**: Accès aux formations.

---

## <a name="projet"></a>PROJET

Ce groupe de navigation permet à l'entrepreneur de gérer son projet.

### Projet

- **Description**: Permet à l'entrepreneur de voir et de mettre à jour les informations de son projet.
- **Page**: Une page dédiée où l'entrepreneur peut remplir et modifier les détails de son projet, tels que le nom, le logo, la description, etc.
- **Actions disponibles**:
    - **Afficher le projet**: Ouvre une fenêtre modale avec les détails du projet.
    - **Enregistrer**: Sauvegarde les modifications apportées au projet.

### Demandes d'Accompagnement

- **Description**: Gérer les demandes d'accompagnement de l'entrepreneur.
- **Permissions**: L'entrepreneur ne peut voir que ses propres demandes.
- **Actions disponibles**:
    - **Lister**: Affiche la liste de ses demandes d'accompagnement avec leur statut.
    - **Créer**: Permet de soumettre une nouvelle demande d'accompagnement.
    - **Voir**: Affiche les détails d'une demande.
    - **Modifier**: Permet de modifier une demande (si le statut le permet).

### DataGroup (Livrables)

- **Description**: Gérer les livrables du projet de l'entrepreneur.
- **Permissions**: L'entrepreneur ne peut voir et gérer que les livrables de son propre projet.
- **Actions disponibles**:
    - **Lister**: Affiche les livrables du projet sous forme de grille.
    - **Joindre un livrable**: Permet d'uploader un nouveau livrable pour le projet.
    - **Télécharger**: Permet de télécharger un livrable existant.
    - **Supprimer**: Permet de supprimer un livrable.

---

## <a name="formation"></a>FORMATION

Ce groupe de navigation donne accès aux ressources de formation.

### Cours

- **Description**: Accéder aux cours de formation.
- **Permissions**: L'entrepreneur a accès aux cours de la SAE à laquelle il est rattaché et qui correspondent à l'étape actuelle de son projet.
- **Actions disponibles**:
    - **Lister**: Affiche la liste des cours disponibles.
    - **Voir**: Affiche les détails d'un cours, y compris le résumé, le lien de la vidéo et les ressources associées.
