# Structure des Composants

## Séparation Landing Page et Sections

### Composants créés :

#### 1. `LandingPage.tsx`
- **Rôle** : Composant principal de la page d'accueil
- **Contenu** :
  - AppBar (navigation)
  - Hero Section avec animations
  - Statistiques animées
  - Boutons CTA principaux
- **Utilisation** : Page d'accueil principale

#### 2. `Presentation.tsx` (modifié)
- **Rôle** : Conteneur pour toutes les sections de contenu
- **Contenu** :
  - Mission
  - Events
  - Tools
  - Projects
  - Support Structures
  - Testimonials
  - FAQ
  - Partners
  - Articles
  - CTA
  - Contact
  - Footer
- **Utilisation** : Sections de contenu après le hero

### Pages utilisant ces composants :

#### `welcome.tsx`
```tsx
<LandingPage />  // Hero + AppBar
<Presentation /> // Toutes les sections
```

#### `landing-page.tsx`
```tsx
<LandingPage />  // Seulement le hero + AppBar
```

### Avantages de cette structure :

1. **Séparation des responsabilités** :
   - LandingPage : Focus sur l'accueil et la conversion
   - Presentation : Focus sur le contenu informatif

2. **Réutilisabilité** :
   - LandingPage peut être utilisé seul pour des pages d'accueil simples
   - Presentation peut être utilisé seul pour des pages de contenu

3. **Maintenance facilitée** :
   - Modifications du hero sans impact sur les sections
   - Modifications des sections sans impact sur le hero

4. **Performance** :
   - Possibilité de lazy loading des sections
   - Animations optimisées pour le hero uniquement

### Structure des fichiers :

```
resources/js/
├── components/
│   ├── LandingPage.tsx     # Hero + AppBar
│   ├── Presentation.tsx    # Sections de contenu
│   └── ...
└── pages/
    ├── welcome.tsx         # LandingPage + Presentation
    └── landing-page.tsx    # LandingPage seul
```
