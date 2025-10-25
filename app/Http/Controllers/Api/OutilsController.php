<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\ProgrammeAccompagnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OutilsController extends Controller
{
    public function index()
    {
        try {
            // Récupérer les formulaires actifs comme outils
            $formulaires = Form::where('is_active', true)
                ->with(['sae', 'user'])
                ->get()
                ->map(function ($form) {
                    return [
                        'id' => $form->id,
                        'title' => $form->title,
                        'description' => $form->description,
                        'image' => $form->image ?: 'https://via.placeholder.com/400x300?text=Outil',
                        'type' => 'Formulaire',
                        'sae' => $form->sae ? $form->sae->nom_sae : 'SAE',
                        'created_at' => $form->created_at ? $form->created_at->format('d F Y') : null,
                        'uuid' => $form->uuid,
                        'is_active' => $form->is_active,
                        'closes_at' => $form->closes_at,
                    ];
                });

            // Récupérer les programmes d'accompagnement actifs comme outils
            $programmes = ProgrammeAccompagnement::where('etat_de_fermeture', false)
                ->with(['sae', 'form'])
                ->get()
                ->map(function ($programme) {
                    return [
                        'id' => $programme->id,
                        'title' => $programme->nom_du_programme,
                        'description' => $programme->description_du_programme,
                        'image' => 'https://via.placeholder.com/400x300?text=Programme',
                        'type' => 'Programme d\'accompagnement',
                        'sae' => $programme->sae ? $programme->sae->nom_sae : 'SAE',
                        'created_at' => $programme->created_at ? $programme->created_at->format('d F Y') : null,
                        'date_debut' => $programme->date_debut,
                        'date_fin' => $programme->date_fin,
                        'debut_inscription' => $programme->debut_inscription,
                        'fin_inscription' => $programme->fin_inscription,
                    ];
                });

            // Combiner les formulaires et programmes
            $outils = $formulaires->concat($programmes);

            return response()->json($outils);
        } catch (\Exception $e) {
            \Log::error('Outils API Error: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du chargement des outils: ' . $e->getMessage()], 500);
        }
    }
}
