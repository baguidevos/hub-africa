# Page de Performances - Koworkers

## Vue d'ensemble

La page de performances (`/performances`) offre un tableau de bord complet pour suivre les métriques clés de la plateforme Koworkers. Elle présente des graphiques interactifs et des statistiques en temps réel sur l'écosystème entrepreneurial.

## Fonctionnalités

### 📊 Graphiques Interactifs

1. **Graphiques linéaires** :
   - Évolution des projets sur 12 mois
   - Évolution des entrepreneurs sur 12 mois
   - Évolution des événements sur 12 mois
   - Évolution des articles sur 12 mois

2. **Graphiques en secteurs (Doughnut)** :
   - Répartition des projets par secteur d'activité
   - Statut des entrepreneurs (Actif, En cours, Terminé)
   - SAEs par université

3. **Graphiques en barres** :
   - Événements organisés par mois
   - Articles publiés par mois

### 📈 Cartes de Statistiques

- **Projets Totaux** : Nombre total de projets sur la plateforme
- **Entrepreneurs Actifs** : Nombre d'entrepreneurs inscrits
- **SAEs Partenaires** : Nombre de structures d'accompagnement
- **Événements Organisés** : Nombre total d'événements

Chaque carte affiche :
- Une icône représentative
- Le chiffre principal
- Une tendance (pourcentage de variation)
- Une description

### 🎯 Métriques Clés

- **Taux de Réussite des Projets** : 85%
- **Satisfaction des Entrepreneurs** : 92%
- **Taux de Participation aux Événements** : 78%

## Architecture Technique

### Backend (Laravel)

**Contrôleur API** : `app/Http/Controllers/Api/PerformanceController.php`
- Méthode `index()` : Récupère toutes les données de performance
- Méthodes privées pour chaque type de données :
  - `getProjetsData()` : Données des projets
  - `getEntrepreneursData()` : Données des entrepreneurs
  - `getSaesData()` : Données des SAEs
  - `getEvenementsData()` : Données des événements
  - `getArticlesData()` : Données des articles

**Routes** :
- `GET /performances` : Page principale
- `GET /api/performances` : API pour les données

### Frontend (React + TypeScript)

**Page principale** : `resources/js/pages/performances.tsx`

**Composants** :
- `ChartComponent` : Composant générique pour les graphiques Chart.js
- `StatCard` : Composant pour les cartes de statistiques

**Technologies utilisées** :
- **Chart.js** : Bibliothèque de graphiques (import dynamique)
- **Framer Motion** : Animations (si nécessaire)
- **Tailwind CSS** : Styling
- **TypeScript** : Typage strict

## Données Affichées

### Projets
- Total des projets
- Répartition par secteur d'activité
- Évolution mensuelle sur 12 mois

### Entrepreneurs
- Total des entrepreneurs
- Répartition par statut
- Évolution mensuelle sur 12 mois

### SAEs (Structures d'Accompagnement Entrepreneurial)
- Total des SAEs
- Répartition par université

### Événements
- Total des événements
- Répartition par catégorie
- Évolution mensuelle sur 12 mois

### Articles
- Total des articles publiés
- Évolution mensuelle sur 12 mois

## Gestion des Erreurs

- **Chargement** : Skeleton loading avec animations
- **Erreur API** : Affichage d'un message d'erreur avec données de démonstration
- **Données vides** : Gestion gracieuse des cas où aucune donnée n'est disponible

## Navigation

La page est accessible via :
- **Menu principal** : Lien "Performances" dans l'AppBar
- **Menu mobile** : Lien "Performances" dans le menu mobile
- **URL directe** : `/performances`

## Personnalisation

### Couleurs des Graphiques
Les couleurs sont définies dans les options Chart.js :
- **Lime** : `#10B981` (projets, tendances positives)
- **Blue** : `#3B82F6` (entrepreneurs)
- **Purple** : `#8B5CF6` (SAEs, articles)
- **Orange** : `#F59E0B` (événements)
- **Red** : `#EF4444` (tendances négatives)

### Responsive Design
- **Desktop** : Grille 2x2 pour les graphiques principaux
- **Tablet** : Grille 1x2 pour les graphiques principaux
- **Mobile** : Grille 1x1 pour tous les graphiques

## Extensions Futures

### Fonctionnalités Possibles
1. **Filtres temporels** : Sélection de périodes personnalisées
2. **Export de données** : PDF, Excel, CSV
3. **Notifications** : Alertes sur les métriques importantes
4. **Comparaisons** : Comparaison entre périodes
5. **Prédictions** : Modèles de prédiction basés sur les tendances

### Intégrations
1. **Google Analytics** : Intégration des données de trafic web
2. **Outils externes** : Intégration avec d'autres plateformes
3. **API tierces** : Données de réseaux sociaux, etc.

## Maintenance

### Mise à jour des Données
Les données sont récupérées en temps réel via l'API. Pour optimiser les performances :
- Considérer la mise en cache des données
- Implémenter un système de rafraîchissement automatique
- Ajouter des indicateurs de fraîcheur des données

### Monitoring
- Surveiller les performances de l'API
- Monitorer les erreurs de chargement des graphiques
- Tracer l'utilisation de la page

## Support

Pour toute question ou problème concernant la page de performances :
1. Vérifier les logs Laravel pour les erreurs API
2. Contrôler la console du navigateur pour les erreurs JavaScript
3. S'assurer que Chart.js est correctement chargé
4. Vérifier la connectivité avec l'API `/api/performances`
