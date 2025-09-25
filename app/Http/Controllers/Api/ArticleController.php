<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Enums\PostStatusEnum;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        try {
            $articles = Post::with(['category', 'user'])
                ->where('status', PostStatusEnum::PUBLISHED)
                ->limit(4)
                ->get()
                ->map(function ($post) {
                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'description' => $post->content ? substr(strip_tags($post->content), 0, 100) . '...' : 'Description de l\'article',
                        'image' => $post->thumbnail ?: 'https://via.placeholder.com/400x300?text=Article',
                        'category' => $post->category ? $post->category->name : 'Article',
                        'author' => $post->user ? $post->user->name : 'Auteur',
                        'created_at' => $post->created_at ? $post->created_at->format('d-m-Y') : null,
                        'slug' => $post->slug
                    ];
                });
            
            return response()->json($articles);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}