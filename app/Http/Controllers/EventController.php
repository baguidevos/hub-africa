<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of events.
     */
    public function index()
    {
        $events = Evenement::with(['sae','activites'])
            ->latest()
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->titre,
                    'description' => $event->description,
                    'image' => $event->affiche
                        ? asset('storage/' . $event->affiche)
                        : ($event->sae && $event->sae->logo
                            ? asset('storage/' . $event->sae->logo)
                            : 'https://via.placeholder.com/400x300?text=Événement'),
                    'category' => 'Événement',
                    'author' => $event->sae ? $event->sae->nom_sae : 'Organisateur',
                    'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
                    'slug' => (string) $event->id,
                    'date_debut' => $event->date_debut ? $event->date_debut->toISOString() : null,
                    'date_fin' => $event->date_fin ? $event->date_fin->toISOString() : null,
                    'lieu' => $event->lieu,
                    'statut' => $event->statut?->value ?? $event->statut,
                    'max_participants' => $event->max_participants,
                ];
            });

        return Inertia::render('all-events', ['events' => $events]);
    }

    /**
     * Display the event detail page.
     */
    public function show($id)
    {
        $event = Evenement::with(['sae', 'activites'])->findOrFail($id);

        $data = [
            'id' => $event->id,
            'title' => $event->titre,
            'description' => $event->description,
            'image' => $event->affiche
                ? asset('storage/' . $event->affiche)
                : ($event->sae && $event->sae->logo
                    ? asset('storage/' . $event->sae->logo)
                    : 'https://via.placeholder.com/800x400?text=Événement'),
            'category' => 'Événement',
            'author' => $event->sae ? $event->sae->nom_sae : 'Organisateur',
            'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
            'slug' => (string) $event->id,
            'date_debut' => $event->date_debut ? $event->date_debut->toISOString() : null,
            'date_fin' => $event->date_fin ? $event->date_fin->toISOString() : null,
            'lieu' => $event->lieu,
            'statut' => $event->statut?->value ?? $event->statut,
            'max_participants' => $event->max_participants,
            'activites' => $event->activites->map(function ($activite) {
                return [
                    'id' => $activite->id,
                    'titre' => $activite->titre,
                    'description' => $activite->description,
                    'date_debut' => $activite->date_debut ? $activite->date_debut->toISOString() : null,
                    'date_fin' => $activite->date_fin ? $activite->date_fin->toISOString() : null,
                    'lieu' => $activite->lieu,
                ];
            }),
        ];

        return Inertia::render('event-detail', ['event' => $data]);
    }
}
