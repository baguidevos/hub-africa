<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of events.
     */
    public function index()
    {
        $events = \App\Models\Post::with(['category', 'user'])
            ->whereHas('category', function($query) {
                $query->where('name', 'Events')
                      ->orWhere('name', 'Événements')
                      ->orWhere('name', 'Evénement');
            })
            ->where('status', \App\Enums\PostStatusEnum::PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'description' => $event->excerpt ?: substr(strip_tags($event->content), 0, 150).'...',
                    'image' => $event->thumbnail ?: 'https://via.placeholder.com/400x300?text=Event',
                    'category' => $event->category ? $event->category->name : 'Event',
                    'author' => $event->user ? $event->user->name : 'Organisateur',
                    'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
                    'slug' => $event->slug,
                    'date_debut' => $event->created_at ? $event->created_at->toISOString() : null, // Fallback
                    'lieu' => 'Lomé, Togo', // Fallback
                ];
            });

        return Inertia::render('all-events', ['events' => $events]);
    }

    /**
     * Display the event detail page.
     */
    public function show($slug)
    {
        $event = \App\Models\Post::with(['category', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $data = [
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->content,
            'image' => $event->thumbnail ?: 'https://via.placeholder.com/800x400?text=Event',
            'category' => $event->category ? $event->category->name : 'Event',
            'author' => $event->user ? $event->user->name : 'Organisateur',
            'created_at' => $event->created_at ? $event->created_at->format('d/m/Y') : null,
            'slug' => $event->slug,
            'date_debut' => $event->created_at ? $event->created_at->toISOString() : null, // Replace with real field if exists
            'lieu' => 'Lomé, Togo', // Replace with real field if exists
        ];

        return Inertia::render('event-detail', ['event' => $data]);
    }
}
