<?php

namespace App\Http\Controllers;

use App\Models\Sae;
use App\Models\Projet;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SaeController extends Controller
{
    /**
     * Display a listing of SAEs.
     */
    public function index()
    {
        $saes = Sae::select('id', 'nom_sae', 'nom_universite', 'logo', 'description', 'vision', 'mission', 'services')
            ->with(['typeSaes:libelle', 'programmeAccompagnements'])
            ->get()
            ->map(function ($sae) {
                return [
                    'id' => $sae->id,
                    'title' => $sae->nom_sae,
                    'university' => $sae->nom_universite,
                    'logo' => $sae->logo ? asset('storage/'.$sae->logo) : 'https://via.placeholder.com/150x150?text='.substr($sae->nom_sae, 0, 2),
                    'description' => $sae->description ?: 'Structure d\'accompagnement à l\'entrepreneuriat dédiée à l\'innovation et au développement de projets.',
                    'vision' => $sae->vision,
                    'mission' => $sae->mission,
                    'services' => $sae->services,
                    'tags' => $sae->typeSaes->pluck('libelle')->toArray() ?: ['Accompagnement', 'Innovation'],
                    'programmes_count' => $sae->programmeAccompagnements->count(),
                ];
            });

        return Inertia::render('all-structures', ['saes' => $saes]);
    }

    /**
     * Display the specified SAE.
     */
    public function show($id)
    {
        $sae = Sae::with(['typeSaes', 'entrepreneurs.projet', 'programmeAccompagnements'])
            ->findOrFail($id);

        // Récupérer les projets des entrepreneurs de ce SAE ayant fait une demande acceptée
        $projets = Projet::whereHas('entrepreneur', function ($query) use ($id) {
            $query->where('sae_id', $id)
                  ->whereHas('demandesAccompagnement', function ($q) {
                      $q->where('statut_demande', 'acceptee');
                  });
        })->with('entrepreneur')->get();

        $saeData = [
            'id' => $sae->id,
            'nom_sae' => $sae->nom_sae,
            'nom_universite' => $sae->nom_universite,
            'email_sae' => $sae->email_sae,
            'logo' => $sae->logo ? asset('storage/'.$sae->logo) : 'https://via.placeholder.com/300x200?text='.substr($sae->nom_sae, 0, 2),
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
            })->toArray(),
        ];

        return Inertia::render('sae-detail', ['sae' => $saeData]);
    }
}
