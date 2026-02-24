<?php

use App\Enums\TypeUserEnum;
use App\Mail\TestMail;
use App\Models\Sae;
use App\Models\TypeUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');



Route::get('/test-mail', function () {
    Mail::to('davidhida108@gmail.com')->send(new TestMail());
    return 'Email envoyé';
});

Route::get('seed_admin', function () {
    \App\Models\Admin::firstOrCreate([
        'nom' => "HIDA",
        'prenom' => "David",
        'email' => 'admin_user@gmail.com',
        'indicatif' => '+228',
        'telephone' => "92407089",
        'is_active' => true,
        'statut_approbation' => true,
        'password' => Hash::make('password'),
        'remember_token' => Str::random(10),
    ]);
    return 'Admin user created';
});


Route::get('maintenance', function () {

    if(app()->isDownForMaintenance()){
        return 'Maintenance activé';
    }
    Artisan::call('down');

    return 'Maintennace activé';
})->name('maintenance');

Route::get('maintenance-up', function () {

    if(app()->isDownForMaintenance()){
        Artisan::call('up');
    }

    return 'Maintennace désactivé';
})->name('maintenance-up');

Route::get('seed_admin_urbain', function () {
    \App\Models\Admin::firstOrCreate([
        'nom' => "AMOUSSOU GAFAN",
        'prenom' => "Urbain",
        'email' => 'equipecube@gmail.com',
        'indicatif' => '+228',
        'telephone' => "70767694",
        'is_active' => true,
        'statut_approbation' => true,
        'password' => Hash::make('Cube45@sae'),
        'remember_token' => Str::random(10),
    ]);
    return 'Admin user created';
});

Route::get('/landing', function () {
    return Inertia::render('landing-page');
})->name('landing');

Route::get('/sae/{id}', function ($id) {
    return Inertia::render('sae-detail', ['id' => $id]);
})->name('sae.detail');

Route::get('/projets', function () {
    $projets = \App\Models\Projet::with(['entrepreneur.sae', 'users'])
        ->get()
        ->map(function ($projet) {
            // Calculer le pourcentage de progression basé sur les champs remplis
            $fields = [
                'problematique', 'presentation_produit_service', 'segments_clients',
                'proposition_valeur', 'resume_projet', 'pitch_projet',
            ];
            $filledFields = array_filter($fields, function ($field) use ($projet) {
                return ! empty($projet->$field) && trim($projet->$field) !== '';
            });
            $progress = round((count($filledFields) / count($fields)) * 100);

            return [
                'id' => $projet->id,
                'title' => $projet->resume_projet ?: 'Projet sans titre',
                'description' => $projet->presentation_produit_service ?: 'Description du projet',
                'image' => $projet->affiche ? asset('').'/storage/'.$projet->affiche: 'https://via.placeholder.com/400x300?text=Projet',
                'tag' => $projet->domaine_projet ?: 'Innovation',
                'progress' => $progress,
                'creator' => [
                    'name' => $projet->entrepreneur ? ($projet->entrepreneur->prenom.' '.$projet->entrepreneur->nom) : 'Créateur inconnu',
                    'role' => $projet->entrepreneur ? $projet->entrepreneur->profession : 'Entrepreneur',
                    'avatar' => null,
                ],
                'sae' => $projet->entrepreneur && $projet->entrepreneur->sae ? [
                    'id' => $projet->entrepreneur->sae->id,
                    'nom' => $projet->entrepreneur->sae->nom_sae,
                    'universite' => $projet->entrepreneur->sae->nom_universite,
                ] : null,
                'created_at' => $projet->created_at ? $projet->created_at->format('d/m/Y') : null,
            ];
        });

    return Inertia::render('all-projects', ['projets' => $projets]);
})->name('all.projects');

Route::get('/structures', function () {
    return Inertia::render('all-structures');
})->name('all.structures');

Route::get('/projet/{id}', function ($id) {
    $projet = \App\Models\Projet::with(['entrepreneur.sae', 'users'])
        ->findOrFail($id);

    // Calculer le pourcentage de progression basé sur les champs remplis
    $fields = [
        'problematique', 'presentation_produit_service', 'segments_clients',
        'proposition_valeur', 'resume_projet', 'pitch_projet',
    ];
    $filledFields = array_filter($fields, function ($field) use ($projet) {
        return ! empty($projet->$field) && trim($projet->$field) !== '';
    });
    $progress = round((count($filledFields) / count($fields)) * 100);

    $projetData = [
        'id' => $projet->id,
        'titre' => $projet->resume_projet ?: 'Projet sans titre',
        'description' => $projet->presentation_produit_service ?: 'Description du projet',
        'problematique' => $projet->problematique ?: 'Problématique non définie',
        'segments_clients' => $projet->segments_clients ?: 'Segments clients non définis',
        'proposition_valeur' => $projet->proposition_valeur ?: 'Proposition de valeur non définie',
        'pitch_projet' => $projet->pitch_projet ?: 'Pitch non disponible',
        'domaine' => $projet->domaine_projet ?: 'Innovation',
        'etape' => $projet->etape_actuelle ?: 'En cours',
        'progress' => $progress,
        'image' => $projet->affiche ? asset('').'/storage/'.$projet->affiche : 'https://via.placeholder.com/800x600?text=Projet',
        'entrepreneur' => [
            'id' => $projet->entrepreneur ? $projet->entrepreneur->id : null,
            'nom' => $projet->entrepreneur ? ($projet->entrepreneur->prenom.' '.$projet->entrepreneur->nom) : 'Créateur inconnu',
            'email' => $projet->entrepreneur ? $projet->entrepreneur->email : null,
            'profession' => $projet->entrepreneur ? $projet->entrepreneur->profession : 'Entrepreneur',
            'sae' => $projet->entrepreneur && $projet->entrepreneur->sae ? [
                'id' => $projet->entrepreneur->sae->id,
                'nom' => $projet->entrepreneur->sae->nom_sae,
                'universite' => $projet->entrepreneur->sae->nom_universite,
            ] : null,
        ],
        'created_at' => $projet->created_at ? $projet->created_at->format('d/m/Y') : null,
        'updated_at' => $projet->updated_at ? $projet->updated_at->format('d/m/Y') : null,
    ];

    // Log pour debug
    Log::info('Projet data prepared:', $projetData);

    return Inertia::render('projet-detail', ['projet' => $projetData]);
})->name('projet.detail');

// API routes for frontend data
Route::get('/api/saes', function () {
    $saes = \App\Models\Sae::select('id', 'nom_sae', 'nom_universite', 'logo', 'description', 'vision', 'mission', 'services')
        ->with('typeSaes:libelle')
        ->get()
        ->map(function ($sae) {
            return [
                'id' => $sae->id,
                'title' => $sae->nom_sae,
                'university' => $sae->nom_universite,
                'logo' => $sae->logo ? asset('').'/storage/'.$sae->logo : 'https://via.placeholder.com/150x150?text='.substr($sae->nom_sae, 0, 2),
                'description' => $sae->description ?: 'Structure d\'accompagnement à l\'entrepreneuriat dédiée à l\'innovation et au développement de projets.',
                'vision' => $sae->vision,
                'mission' => $sae->mission,
                'services' => $sae->services,
                'tags' => $sae->typeSaes->pluck('libelle')->toArray() ?: ['Accompagnement', 'Innovation'],
            ];
        });

    return response()->json($saes);
})->name('api.saes');

Route::get('/api/saes/{id}', function ($id) {
    $sae = \App\Models\Sae::with(['typeSaes', 'entrepreneurs.projet', 'programmeAccompagnements'])
        ->findOrFail($id);

    // Récupérer les projets des entrepreneurs de ce SAE
    $projets = \App\Models\Projet::whereHas('entrepreneur', function ($query) use ($id) {
        $query->where('sae_id', $id);
    })->with('entrepreneur')->get();

    return response()->json([
        'id' => $sae->id,
        'nom_sae' => $sae->nom_sae,
        'nom_universite' => $sae->nom_universite,
        'email_sae' => $sae->email_sae,
        'logo' => $sae->logo ? asset('').'/storage/'.$sae->logo : 'https://via.placeholder.com/300x200?text='.substr($sae->nom_sae, 0, 2),
        'vision' => $sae->vision,
        'mission' => $sae->mission,
        'objectifs' => $sae->objectifs,
        'services' => $sae->services,
        'description' => $sae->description,
        'type_saes' => $sae->typeSaes->pluck('libelle')->toArray(),
        'entrepreneurs_count' => $sae->entrepreneurs->count(),
        'programmes_count' => $sae->programmeAccompagnements->count(),
        'projets' => $projets->map(function ($projet) {
            return [
                'id' => $projet->id,
                'titre' => $projet->resume_projet ?: 'Projet sans titre',
                'description' => $projet->presentation_produit_service ?: 'Description du projet',
                'domaine' => $projet->domaine_projet ?: 'Innovation',
                'etape' => $projet->etape_actuelle ?: 'En cours',
                'entrepreneur' => $projet->entrepreneur ? $projet->entrepreneur->prenom.' '.$projet->entrepreneur->nom : 'Inconnu',
            ];
        }),
    ]);
})->name('api.saes.detail');

Route::get('/api/projets', function () {
    $projets = \App\Models\Projet::with(['entrepreneur', 'users'])
        ->get()
        ->map(function ($projet) {
            // Calculer le pourcentage de progression basé sur les champs remplis
            $fields = [
                'problematique', 'presentation_produit_service', 'segments_clients',
                'proposition_valeur', 'resume_projet', 'pitch_projet',
            ];
            $filledFields = array_filter($fields, function ($field) use ($projet) {
                return ! empty($projet->$field) && trim($projet->$field) !== '';
            });
            $progress = round((count($filledFields) / count($fields)) * 100);

            return [
                'id' => $projet->id,
                'title' => $projet->resume_projet ? substr($projet->resume_projet, 0, 50).'...' : 'Projet sans titre',
                'description' => $projet->presentation_produit_service ?: 'Description du projet',
                'image' => $projet->affiche ?: 'https://via.placeholder.com/400x300?text=Projet',
                'tag' => $projet->domaine_projet ?: 'Innovation',
                'progress' => $progress,
                'creator' => [
                    'name' => $projet->entrepreneur ? ($projet->entrepreneur->prenom.' '.$projet->entrepreneur->nom) : 'Créateur inconnu',
                    'role' => $projet->entrepreneur ? $projet->entrepreneur->profession : 'Entrepreneur',
                    'avatar' => null,
                ],
            ];
        });

    return response()->json($projets);
})->name('api.projets');

Route::get('/api/projets/{id}', function ($id) {
    $projet = \App\Models\Projet::with(['entrepreneur.sae', 'users'])
        ->findOrFail($id);

    // Calculer le pourcentage de progression basé sur les champs remplis
    $fields = [
        'problematique', 'presentation_produit_service', 'segments_clients',
        'proposition_valeur', 'resume_projet', 'pitch_projet',
    ];
    $filledFields = array_filter($fields, function ($field) use ($projet) {
        return ! empty($projet->$field) && trim($projet->$field) !== '';
    });
    $progress = round((count($filledFields) / count($fields)) * 100);

    return response()->json([
        'id' => $projet->id,
        'titre' => $projet->resume_projet ?: 'Projet sans titre',
        'description' => $projet->presentation_produit_service ?: 'Description du projet',
        'problematique' => $projet->problematique ?: 'Problématique non définie',
        'segments_clients' => $projet->segments_clients ?: 'Segments clients non définis',
        'proposition_valeur' => $projet->proposition_valeur ?: 'Proposition de valeur non définie',
        'pitch_projet' => $projet->pitch_projet ?: 'Pitch non disponible',
        'domaine' => $projet->domaine_projet ?: 'Innovation',
        'etape' => $projet->etape_actuelle ?: 'En cours',
        'progress' => $progress,
        'image' =>$projet->affiche ? asset('').'/storage/'.$projet->affiche: 'https://via.placeholder.com/400x300?text=Projet',
        'entrepreneur' => [
            'id' => $projet->entrepreneur ? $projet->entrepreneur->id : null,
            'nom' => $projet->entrepreneur ? ($projet->entrepreneur->prenom.' '.$projet->entrepreneur->nom) : 'Créateur inconnu',
            'email' => $projet->entrepreneur ? $projet->entrepreneur->email : null,
            'profession' => $projet->entrepreneur ? $projet->entrepreneur->profession : 'Entrepreneur',
            'sae' => $projet->entrepreneur && $projet->entrepreneur->sae ? [
                'id' => $projet->entrepreneur->sae->id,
                'nom' => $projet->entrepreneur->sae->nom_sae,
                'universite' => $projet->entrepreneur->sae->nom_universite,
            ] : null,
        ],
        'created_at' => $projet->created_at ? $projet->created_at->format('d/m/Y') : null,
        'updated_at' => $projet->updated_at ? $projet->updated_at->format('d/m/Y') : null,
    ]);
})->name('api.projets.detail');

Route::get('/api/events', [\App\Http\Controllers\Api\EventController::class, 'index'])->name('api.events');

Route::get('/api/events/{id}', [\App\Http\Controllers\Api\EventController::class, 'show'])->name('api.events.detail');

Route::get('/event-detail', function () {
    return Inertia::render('event-detail');
})->name('event.detail');

Route::get('/all-events', function () {
    return Inertia::render('all-events');
})->name('all.events');

Route::get('/performances', function () {
    return Inertia::render('performances');
})->name('performances');

Route::get('/account-type-selection', function () {
    return Inertia::render('account-type-selection');
})->name('account.type.selection');

// Entrepreneur routes
// Route::get('/entrepreneur/login', function () {
//     return Inertia::render('entrepreneur-login');
// })->name('entrepreneur.login');

// Route::get('/entrepreneur/register', function () {
//     return Inertia::render('entrepreneur-register');
// })->name('entrepreneur.register');

// SAE routes
Route::get('/sae/login', function () {
    return Inertia::render('sae-login');
})->name('sae.login');

Route::get('/sae/register', function () {
    return Inertia::render('sae-register');
})->name('sae.register');

// Coach routes
Route::get('/coach/login', function () {
    return Inertia::render('coach-login');
})->name('coach.login');

Route::get('/coach/register', function () {
    return Inertia::render('coach-register');
})->name('coach.register');

Route::get('/article/{slug}', function ($slug) {
    $post = \App\Models\Post::where('slug', $slug)
        ->where('status', \App\Enums\PostStatusEnum::PUBLISHED)
        ->with(['category', 'user'])
        ->first();

    if (! $post) {
        abort(404);
    }

    $article = [
        'id' => $post->id,
        'title' => $post->title,
        'content' => $post->content,
        'excerpt' => $post->excerpt,
        'image' => $post->thumbnail ?: 'https://via.placeholder.com/800x400?text=Article',
        'category' => $post->category ? $post->category->name : 'Article',
        'author' => $post->user ? $post->user->name : 'Auteur',
        'created_at' => $post->created_at ? $post->created_at->format('d F Y') : null,
        'updated_at' => $post->updated_at ? $post->updated_at->format('d F Y') : null,
        'slug' => $post->slug,
    ];

    return Inertia::render('article-detail', ['article' => $article]);
})->name('article.detail');

Route::get('/articles', function () {
    $posts = \App\Models\Post::with(['category', 'user'])
        ->where('status', \App\Enums\PostStatusEnum::PUBLISHED)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'description' => $post->excerpt ?: substr(strip_tags($post->content), 0, 150).'...',
                'image' => $post->thumbnail ?: 'https://via.placeholder.com/400x300?text=Article',
                'category' => $post->category ? $post->category->name : 'Article',
                'author' => $post->user ? $post->user->name : 'Auteur',
                'created_at' => $post->created_at ? $post->created_at->format('d F Y') : null,
                'slug' => $post->slug,
            ];
        });

    return Inertia::render('all-articles', ['articles' => $posts]);
})->name('all.articles');

Route::get('/entrepreneur/projet/{record}/view', \App\Livewire\Filament\Entrepreneur\ProjectView::class)->name('entrepreneur.projet-record.view');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
