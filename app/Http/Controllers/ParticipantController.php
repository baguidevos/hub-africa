<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ParticipantController extends Controller
{
    /**
     * Enregistrer un participant à un événement.
     */
    public function store(Request $request, Evenement $evenement)
    {
        $validated = $request->validate([
            'nom'    => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255'],
        ]);

        // Vérifier si l'événement est complet
        if (
            $evenement->max_participants !== null &&
            $evenement->participants()->count() >= $evenement->max_participants
        ) {
            return response()->json(
                ['error' => 'Le nombre maximum de participants est atteint.'],
                422
            );
        }

        // Vérifier si le participant est déjà inscrit
        $dejaInscrit = $evenement->participants()
            ->where('email', $validated['email'])
            ->exists();

        if ($dejaInscrit) {
            return response()->json(
                ['error' => 'Cette adresse email est déjà inscrite à cet événement.'],
                422
            );
        }

        $participant = $evenement->participants()->create($validated);

        return response()->json($participant, 201);
    }
}
