<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Enums\PostStatusEnum;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Post::with(['category', 'user', 'tags', 'sae'])
                ->where('status', PostStatusEnum::PUBLISHED);

            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', "%{$searchTerm}%")
                      ->orWhere('content', 'like', "%{$searchTerm}%")
                      ->orWhere('slug', 'like', "%{$searchTerm}%");
                });
            }

            // Filter by category (ID or slug)
            if ($request->has('category') && !empty($request->category)) {
                $query->where('post_category_id', $request->category);
            }

            if ($request->has('category_slug') && !empty($request->category_slug)) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category_slug);
                });
            }

            // Filter by author (user ID)
            if ($request->has('author') && !empty($request->author)) {
                $query->where('user_id', $request->author);
            }

            // Filter by tags (comma-separated tag IDs)
            if ($request->has('tags') && !empty($request->tags)) {
                $tagIds = is_array($request->tags) ? $request->tags : explode(',', $request->tags);
                $tagIds = array_map('trim', $tagIds);
                $query->whereHas('tags', function ($q) use ($tagIds) {
                    $q->whereIn('tags.id', $tagIds);
                });
            }

            // Filter by SAE
            if ($request->has('sae') && !empty($request->sae)) {
                $query->where('sae_id', $request->sae);
            }

            // Filter by date range
            if ($request->has('date_from') && !empty($request->date_from)) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to') && !empty($request->date_to)) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at'); // Default: created_at
            $sortOrder = $request->get('sort_order', 'desc'); // Default: desc
            
            // Validate sort_by to prevent SQL injection
            $allowedSortFields = ['created_at', 'title', 'updated_at'];
            if (!in_array($sortBy, $allowedSortFields)) {
                $sortBy = 'created_at';
            }
            
            // Validate sort_order
            $sortOrder = strtolower($sortOrder) === 'asc' ? 'asc' : 'desc';
            
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = min((int) ($request->get('per_page', 12)), 100); // Max 100 per page
            $perPage = max($perPage, 1); // Min 1 per page

            $articles = $query->paginate($perPage);

            // Transform the results
            $transformedArticles = $articles->getCollection()->map(function ($post) {
                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'description' => $post->content ? substr(strip_tags($post->content), 0, 100) . '...' : 'Description de l\'article',
                        'image' => $post->thumbnail ?: 'https://via.placeholder.com/400x300?text=Article',
                    'category' => $post->category ? [
                        'id' => $post->category->id,
                        'name' => $post->category->name,
                        'slug' => $post->category->slug,
                    ] : null,
                    'author' => $post->user ? [
                        'id' => $post->user->id,
                        'name' => $post->user->name,
                    ] : null,
                    'tags' => $post->tags ? $post->tags->map(function ($tag) {
                        return [
                            'id' => $tag->id,
                            'libelle' => $tag->libelle,
                        ];
                    })->toArray() : [],
                    'sae' => $post->sae ? [
                        'id' => $post->sae->id,
                        'nom_sae' => $post->sae->nom_sae,
                    ] : null,
                        'created_at' => $post->created_at ? $post->created_at->format('d-m-Y') : null,
                    'updated_at' => $post->updated_at ? $post->updated_at->format('d-m-Y') : null,
                    'slug' => $post->slug,
                    ];
                });
            
            return response()->json([
                'data' => $transformedArticles,
                'meta' => [
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                    'per_page' => $articles->perPage(),
                    'total' => $articles->total(),
                    'from' => $articles->firstItem(),
                    'to' => $articles->lastItem(),
                ],
                'links' => [
                    'first' => $articles->url(1),
                    'last' => $articles->url($articles->lastPage()),
                    'prev' => $articles->previousPageUrl(),
                    'next' => $articles->nextPageUrl(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}