<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        try {
            $events = Evenement::with(['sae'])
                ->get()
                ->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'title' => $event->titre,
                        'description' => $event->description,
                        'image' => $event->sae && $event->sae->logo ? asset('storage/' . $event->sae->logo) : 'https://via.placeholder.com/400x300?text=Événement',
                        'category' => 'Événement',
                        'author' => $event->sae ? $event->sae->nom_sae : 'Organisateur',
                        'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
                        'slug' => (string)$event->id,
                        'date_debut' => $event->date_debut ? $event->date_debut->format('Y-m-d H:i:s') : null,
                        'date_fin' => $event->date_fin ? $event->date_fin->format('Y-m-d H:i:s') : null,
                        'lieu' => $event->lieu,
                        'statut' => $event->statut ? $event->statut->value : null,
                        'max_participants' => $event->max_participants,
                        'current_participants' => $event->participants()->count(),
                    ];
                });
            
            return response()->json($events);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $event = Evenement::with(['sae', 'participants'])->findOrFail($id);

            return response()->json([
                'id' => $event->id,
                'title' => $event->titre,
                'description' => $event->description,
                'image' => $event->sae && $event->sae->logo ? asset('storage/' . $event->sae->logo) : 'https://via.placeholder.com/800x600?text=Événement',
                'category' => 'Événement',
                'author' => $event->sae ? $event->sae->nom_sae : 'Organisateur',
                'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
                'slug' => (string)$event->id,
                'date_debut' => $event->date_debut ? $event->date_debut->format('Y-m-d H:i:s') : null,
                'date_fin' => $event->date_fin ? $event->date_fin->format('Y-m-d H:i:s') : null,
                'lieu' => $event->lieu,
                'statut' => $event->statut ? $event->statut->value : null,
                'max_participants' => $event->max_participants,
                'current_participants' => $event->participants()->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Événement non trouvé'], 404);
        }
    }
}