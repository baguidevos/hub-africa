# 📊 Guide des Seeders et Factories

Ce document explique comment utiliser les seeders et factories pour remplir la base de données avec des données de test.

## 🚀 Utilisation Rapide

### Remplir toute la base de données

Pour remplir rapidement toute la base de données avec un jeu complet de données réalistes :

```bash
php artisan db:seed --class=CompleteDatabaseSeeder
```

### Réinitialiser et remplir la base de données

Pour supprimer toutes les données existantes et remplir avec des nouvelles données :

```bash
php artisan migrate:fresh --seed --seeder=CompleteDatabaseSeeder
```

### Utiliser le seeder par défaut

Le `DatabaseSeeder` contient un jeu de données minimal pour démarrer :

```bash
php artisan db:seed
```

## 📦 Seeders Disponibles

### 1. **CompleteDatabaseSeeder** (Recommandé)
Seeder principal qui crée un jeu complet de données pour tous les modèles.

**Ce qu'il génère :**
- ✅ 5 SAEs avec leurs types
- ✅ Types d'utilisateurs (Admin, Responsable, Coach, Entrepreneur, Partenaire)
- ✅ 1 Admin global + Responsables et Coachs par SAE (environ 20-30 utilisateurs)
- ✅ 20 Entrepreneurs répartis entre les SAEs
- ✅ 1 Projet par entrepreneur (20 projets)
- ✅ 10-20 Formulaires
- ✅ 10-25 Programmes d'accompagnement
- ✅ 15 Demandes d'accompagnement
- ✅ 10 Accompagnements actifs
- ✅ 25-50 Posts avec catégories et tags
- ✅ 15-30 Événements avec activités et participants
- ✅ 25-50 Cours avec ressources
- ✅ 15-60 Livrables de projets
- ✅ 30-100 Réponses de formulaires
- ✅ 10 Notations

**Credentials par défaut :**
- Admin : `admin@example.com` / `password`
- Tous les autres utilisateurs : `{email}` / `password`

### 2. **DatabaseSeeder**
Seeder minimal qui crée :
- Types d'utilisateurs
- 1 SAE de test
- 1 Utilisateur admin
- 1 Entrepreneur
- 1 Projet

### 3. **TypeUserSeeder**
Crée uniquement les types d'utilisateurs (Admin, Responsable, Coach, Entrepreneur, Partenaire).

```bash
php artisan db:seed --class=TypeUserSeeder
```

### 4. **TypeSaeSeeder**
Crée uniquement les types de SAE.

```bash
php artisan db:seed --class=TypeSaeSeeder
```

### 5. **FormSeeder**
Crée des formulaires avec des champs prédéfinis.

```bash
php artisan db:seed --class=FormSeeder
```

### 6. **PostSeeder**
Crée des posts de blog.

```bash
php artisan db:seed --class=PostSeeder
```

## 🏭 Factories Disponibles

Toutes les factories peuvent être utilisées individuellement dans Tinker ou vos propres seeders :

```bash
php artisan tinker
```

### Exemples d'utilisation des Factories

```php
// Créer 1 SAE
\App\Models\Sae::factory()->create();

// Créer 10 SAEs
\App\Models\Sae::factory()->count(10)->create();

// Créer un entrepreneur avec un projet
$entrepreneur = \App\Models\Entrepreneur::factory()->create();
$projet = \App\Models\Projet::factory()->create(['entrepreneur_id' => $entrepreneur->id]);

// Créer un accompagnement en cours
\App\Models\AccompagnementActif::factory()->enCours()->create();

// Créer un accompagnement terminé
\App\Models\AccompagnementActif::factory()->termine()->create();

// Créer une notation excellente
\App\Models\Notation::factory()->excellente()->create();

// Créer un utilisateur Coach
$typeCoach = \App\Models\TypeUser::where('libelle', 'Coach')->first();
\App\Models\User::factory()->create(['type_user_id' => $typeCoach->id]);

// Créer un événement avec 5 activités
$evenement = \App\Models\Evenement::factory()->create();
\App\Models\Activite::factory()->count(5)->create(['evenement_id' => $evenement->id]);

// Créer un post publié
\App\Models\Post::factory()->create(['status' => \App\Enums\PostStatusEnum::PUBLISHED]);

// Créer une réponse de formulaire incomplète
\App\Models\FormResponse::factory()->incomplete()->create();
```

## 🎯 Factories avec États Spéciaux

Certaines factories ont des états personnalisés :

### AccompagnementActifFactory
```php
// En cours
AccompagnementActif::factory()->enCours()->create();

// Terminé
AccompagnementActif::factory()->termine()->create();
```

### NotationFactory
```php
// Excellente notation (5/5)
Notation::factory()->excellente()->create();

// Notation faible (1-2/5)
Notation::factory()->faible()->create();
```

### FormResponseFactory
```php
// Réponse complète
FormResponse::factory()->create();

// Réponse incomplète
FormResponse::factory()->incomplete()->create();
```

### TypeUserFactory
```php
// Créer des utilisateurs de types spécifiques
TypeUser::factory()->webmaster()->create();
TypeUser::factory()->responsable()->create();
TypeUser::factory()->coach()->create();
TypeUser::factory()->entrepreneur()->create();
```

## 📋 Liste Complète des Factories

| Modèle | Factory | Notes |
|--------|---------|-------|
| AccompagnementActif | ✅ | États: enCours(), termine() |
| Activite | ✅ | - |
| Admin | ✅ | - |
| BusinessPlan | ✅ | - |
| Cour | ✅ | - |
| DemandeAccompagnement | ✅ | - |
| DocumentsSae | ✅ | - |
| Entrepreneur | ✅ | - |
| Evenement | ✅ | - |
| Form | ✅ | - |
| FormResponse | ✅ | État: incomplete() |
| LivrableProjet | ✅ | - |
| Notation | ✅ | États: excellente(), faible() |
| Participant | ✅ | - |
| Post | ✅ | - |
| PostCategory | ✅ | - |
| ProgrammeAccompagnement | ✅ | - |
| Projet | ✅ | - |
| RessourceCour | ✅ | - |
| Sae | ✅ | - |
| Tag | ✅ | - |
| TypeDocumentSae | ✅ | - |
| TypeLivrableEntrepreneur | ✅ | - |
| TypeSae | ✅ | - |
| TypeUser | ✅ | États: webmaster(), responsable(), coach(), entrepreneur() |
| User | ✅ | - |

## 🔧 Personnalisation

### Créer votre propre seeder

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MonSeederPersonnalise extends Seeder
{
    public function run(): void
    {
        // Créer 3 SAEs
        $saes = \App\Models\Sae::factory()->count(3)->create();
        
        // Pour chaque SAE, créer 5 entrepreneurs
        foreach ($saes as $sae) {
            $entrepreneurs = \App\Models\Entrepreneur::factory()
                ->count(5)
                ->create(['sae_id' => $sae->id]);
            
            // Pour chaque entrepreneur, créer un projet
            foreach ($entrepreneurs as $entrepreneur) {
                \App\Models\Projet::factory()->create([
                    'entrepreneur_id' => $entrepreneur->id
                ]);
            }
        }
    }
}
```

Puis exécutez :
```bash
php artisan db:seed --class=MonSeederPersonnalise
```

## ⚠️ Notes Importantes

1. **Données de test uniquement** : Ces seeders sont conçus pour générer des données de test. Ne les utilisez jamais en production !

2. **Réinitialisation** : `migrate:fresh` supprimera TOUTES les données existantes. Soyez prudent !

3. **Relations** : Les seeders gèrent automatiquement les relations entre modèles (SAE ↔ Entrepreneurs ↔ Projets, etc.)

4. **Images** : Les images générées utilisent des placeholders. Remplacez-les par de vraies images si nécessaire.

5. **Performance** : Le `CompleteDatabaseSeeder` peut prendre quelques minutes pour s'exécuter complètement.

## 🐛 Dépannage

### Erreur de clé étrangère
Si vous obtenez des erreurs de clé étrangère, assurez-vous d'exécuter les migrations d'abord :
```bash
php artisan migrate:fresh
php artisan db:seed --class=CompleteDatabaseSeeder
```

### Données manquantes
Si certaines données ne sont pas créées, vérifiez que toutes les migrations ont bien été exécutées :
```bash
php artisan migrate:status
```

### Erreurs de validation
Certaines factories peuvent échouer si les validations des modèles sont trop strictes. Ajustez les factories en conséquence.

## 📚 Ressources

- [Documentation Laravel Seeders](https://laravel.com/docs/seeding)
- [Documentation Laravel Factories](https://laravel.com/docs/eloquent-factories)
- [Faker Documentation](https://fakerphp.github.io/)
