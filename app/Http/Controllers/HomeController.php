<?php

namespace App\Http\Controllers;

use App\Enums\PostStatusEnum;
use App\Models\Evenement;
use App\Models\Post;
use App\Models\Projet;
use App\Models\Sae;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $projets = Projet::with(['entrepreneur.sae', 'users'])
            ->whereHas('entrepreneur.demandesAccompagnement', function ($query) {
                $query->where('statut_demande', 'acceptee');
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($projet) {
                $fields = ['problematique', 'presentation_produit_service', 'segments_clients', 'proposition_valeur', 'resume_projet', 'pitch_projet'];
                $filledFields = array_filter($fields, function ($field) use ($projet) {
                    return ! empty($projet->$field) && trim($projet->$field) !== '';
                });
                $progress = count($fields) > 0 ? round((count($filledFields) / count($fields)) * 100) : 0;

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

        $events = Evenement::with(['sae'])
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($event) {
                return [
                    'id'               => $event->id,
                    'title'            => $event->titre,
                    'description'      => $event->description,
                    'image'            => $event->affiche
                        ? asset('storage/' . $event->affiche)
                        : ($event->sae && $event->sae->logo
                            ? asset('storage/' . $event->sae->logo)
                            : 'https://via.placeholder.com/400x300?text=Événement'),
                    'category'         => 'Événement',
                    'author'           => $event->sae ? $event->sae->nom_sae : 'Organisateur',
                    'created_at'       => $event->created_at ? $event->created_at->format('d/m/Y') : null,
                    'slug'             => (string) $event->id,
                    'date_debut'       => $event->date_debut ? $event->date_debut->toISOString() : null,
                    'date_fin'         => $event->date_fin ? $event->date_fin->toISOString() : null,
                    'lieu'             => $event->lieu,
                    'statut'           => $event->statut?->value ?? $event->statut,
                    'max_participants' => $event->max_participants,
                ];
            });

        $saes = Sae::select('id', 'nom_sae', 'nom_universite', 'logo', 'description')
            ->with('typeSaes:libelle')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($sae) {
                return [
                    'id' => $sae->id,
                    'title' => $sae->nom_sae,
                    'university' => $sae->nom_universite,
                    'logo' => $sae->logo ? asset('storage/'.$sae->logo) : 'https://via.placeholder.com/150x150?text='.substr($sae->nom_sae, 0, 2),
                    'description' => $sae->description ?: 'Structure d\'accompagnement à l\'entrepreneuriat dédiée à l\'innovation et au développement de projets.',
                    'tags' => $sae->typeSaes->pluck('libelle')->toArray() ?: ['Accompagnement', 'Innovation'],
                ];
            });

        $posts = Post::with(['category', 'user'])
            ->where('status', PostStatusEnum::PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function ($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'description' => $post->excerpt ?: substr(strip_tags($post->content), 0, 150).'...',
                    'image' => $post->thumbnail ? asset('storage/'.$post->thumbnail) : 'https://via.placeholder.com/400x300?text=Article',
                    'category' => $post->category ? $post->category->name : 'Article',
                    'author' => $post->user ? $post->user->name : 'Auteur',
                    'created_at' => $post->created_at ? $post->created_at->format('d F Y') : null,
                    'slug' => $post->slug,
                ];
            });

        return Inertia::render('welcome', [
            'projets' => $projets,
            'events' => $events,
            'saes' => $saes,
            'articles' => $posts
        ]);
    }
}
