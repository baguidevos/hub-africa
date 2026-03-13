<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index()
    {
        $projets = Projet::with(['entrepreneur.sae', 'users'])
            ->whereHas('entrepreneur.demandesAccompagnement', function ($query) {
                $query->where('statut_demande', 'acceptee');
            })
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
                    'image' => $projet->affiche ? asset('storage/'.$projet->affiche) : 'https://via.placeholder.com/400x300?text=Projet',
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
    }

    /**
     * Display the specified project.
     */
    public function show($id)
    {
        $projet = Projet::with(['entrepreneur.sae', 'users'])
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
            'image' => $projet->affiche ? asset('storage/'.$projet->affiche) : 'https://via.placeholder.com/800x600?text=Projet',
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

        return Inertia::render('projet-detail', ['projet' => $projetData]);
    }
}
