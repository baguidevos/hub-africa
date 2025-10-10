# Guide des Couleurs - IYBA-SEED

## Couleurs Principales

### Couleur Primaire
- **Vert Lime** : `#9AE600` (lime-400)
- **Usage** : Boutons principaux, liens, éléments d'accentuation
- **Classes** : `bg-lime-400`, `text-lime-600`, `border-lime-400`

### Couleur Secondaire
- **Orange/Jaune** : `#F9B104`
- **Usage** : Éléments secondaires, badges, alertes, highlights
- **Classes disponibles** :

#### Classes CSS personnalisées :
- `.text-secondary-color` - Texte en couleur secondaire
- `.bg-secondary-color` - Fond en couleur secondaire  
- `.border-secondary-color` - Bordure en couleur secondaire

#### Classes Tailwind personnalisées :
- `.text-secondary-custom` - Texte en couleur secondaire
- `.bg-secondary-custom` - Fond en couleur secondaire
- `.border-secondary-custom` - Bordure en couleur secondaire
- `.hover:text-secondary-custom` - Texte en couleur secondaire au hover
- `.hover:bg-secondary-custom` - Fond en couleur secondaire au hover
- `.hover:border-secondary-custom` - Bordure en couleur secondaire au hover

## Exemples d'utilisation

### Badge avec couleur secondaire
```html
<span class="inline-flex items-center px-3 py-1 text-sm font-medium text-white bg-secondary-custom rounded-full">
    Nouveau
</span>
```

### Bouton avec couleur secondaire
```html
<button class="px-4 py-2 bg-secondary-custom text-white hover:bg-secondary-custom/90 transition-colors">
    Action Secondaire
</button>
```

### Texte d'accentuation
```html
<h2 class="text-2xl font-bold text-secondary-custom">
    Titre Important
</h2>
```

### Bordure avec couleur secondaire
```html
<div class="border-2 border-secondary-custom p-4 rounded-lg">
    Contenu avec bordure secondaire
</div>
```

## Règles d'utilisation

1. **Couleur Primaire (Vert)** : Utilisée pour les actions principales et les éléments de navigation
2. **Couleur Secondaire (Orange)** : Utilisée pour les éléments secondaires, les badges, les alertes et les highlights
3. **Contraste** : Toujours vérifier le contraste pour l'accessibilité
4. **Cohérence** : Utiliser les couleurs de manière cohérente dans toute l'application

## Variables CSS

Les couleurs sont définies dans `resources/css/app.css` :

```css
--secondary-color: #F9B104;
--color-secondary-custom: #F9B104;
```





