<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Enums\PostStatusEnum;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        try {
            $events = Post::with(['category', 'user'])
                ->where('status', PostStatusEnum::PUBLISHED)
                ->limit(6)
                ->get()
                ->map(function ($post) {
                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'description' => $post->content ? substr(strip_tags($post->content), 0, 150) . '...' : 'Description de l\'événement',
                        'image' => $post->thumbnail ?: 'https://via.placeholder.com/400x300?text=Événement',
                        'category' => $post->category ? $post->category->name : 'Événement',
                        'author' => $post->user ? $post->user->name : 'Organisateur',
                        'created_at' => $post->created_at ? $post->created_at->format('d/m/Y') : null,
                        'slug' => $post->slug
                    ];
                });
            
            return response()->json($events);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}