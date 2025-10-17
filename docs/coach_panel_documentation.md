# Documentation du Panel Coach

Ce document décrit le fonctionnement et l'utilisation du panel coach de l'application.

## Accès au Panel Coach

L'accès au panel coach est réservé aux utilisateurs authentifiés avec le rôle de `Coach`. L'authentification est gérée par le guard `web` et le modèle `User`.

## Tableau de Bord

Le tableau de bord du coach affiche les informations du compte de l'utilisateur connecté et un bouton de déconnexion.

## Ressources et Pages

### Projets

- **Description**: Gérer les projets qui sont assignés au coach.
- **Permissions**: Le coach ne peut voir que les projets qui lui sont assignés.
- **Actions disponibles**:
    - **Lister**: Affiche la liste des projets assignés au coach.
    - **Voir**: Affiche les détails d'un projet.
    - **Modifier**: Permet de mettre à jour les informations d'un projet.
    - **DataGroup**: Affiche les données relatives à un projet.

### Livrables des projets

- **Description**: Visualiser les livrables des projets assignés au coach.
- **Permissions**: Le coach ne peut voir que les livrables des projets qui lui sont assignés.
- **Page**: Cette section est une page personnalisée qui affiche les projets sous forme de dossiers. En cliquant sur un dossier, on accède à la page `datagroup` du projet pour voir les livrables.

### Entrepreneurs

- **Description**: Consulter la liste des entrepreneurs dont les projets sont assignés au coach.
- **Permissions**: Le coach ne peut voir que les entrepreneurs dont les projets lui sont assignés.
- **Page**: Cette section est une page personnalisée qui affiche un tableau avec le nom de l'entrepreneur, le nom de son projet et la SAE de provenance.
