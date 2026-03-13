<?php

namespace App\Http\Controllers;

use App\Enums\PostStatusEnum;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArticleController extends Controller
{
    /**
     * Display a listing of articles.
     */
    public function index()
    {
        $posts = Post::with(['category', 'user'])
            ->where('status', PostStatusEnum::PUBLISHED)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'description' => $post->excerpt ?: substr(strip_tags($post->content), 0, 150).'...',
                    'image' => $post->thumbnail ?: 'https://via.placeholder.com/400x300?text=Article',
                    'category' => $post->category ? $post->category->name : 'Article',
                    'author' => $post->user ? $post->user->name : 'Auteur',
                    'created_at' => $post->created_at ? $post->created_at->format('d F Y') : null,
                    'slug' => $post->slug,
                ];
            });

        return Inertia::render('all-articles', ['articles' => $posts]);
    }

    /**
     * Display the specified article.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', PostStatusEnum::PUBLISHED)
            ->with(['category', 'user'])
            ->firstOrFail();

        $article = [
            'id' => $post->id,
            'title' => $post->title,
            'content' => $post->content,
            'excerpt' => $post->excerpt,
            'image' => $post->thumbnail ?: 'https://via.placeholder.com/800x400?text=Article',
            'category' => $post->category ? $post->category->name : 'Article',
            'author' => $post->user ? $post->user->name : 'Auteur',
            'created_at' => $post->created_at ? $post->created_at->format('d F Y') : null,
            'updated_at' => $post->updated_at ? $post->updated_at->format('d F Y') : null,
            'slug' => $post->slug,
        ];

        return Inertia::render('article-detail', ['article' => $article]);
    }
}
