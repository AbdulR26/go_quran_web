<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleApiController extends Controller
{
    /**
     * Get published articles list with optional filtering.
     */
    public function getArticles(Request $request): JsonResponse
    {
        $query = Article::with(['category', 'author'])
            ->whereHas('status', function ($q) {
                $q->where('slug', 'published');
            });

        // Filter by category slug or ID
        if ($request->has('category')) {
            $category = $request->input('category');
            $query->whereHas('category', function ($q) use ($category) {
                if (is_numeric($category)) {
                    $q->where('id', $category);
                } else {
                    $q->where('slug', $category);
                }
            });
        }

        // Search by keyword
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                  ->orWhere('excerpt', 'like', '%' . $keyword . '%')
                  ->orWhere('body', 'like', '%' . $keyword . '%');
            });
        }

        // Sorting
        $orderBy = $request->input('order_by', 'published_at');
        $orderDir = $request->input('order_dir', 'desc');
        
        $allowedOrderColumns = ['published_at', 'created_at', 'title'];
        if (in_array($orderBy, $allowedOrderColumns)) {
            $query->orderBy($orderBy, $orderDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('published_at');
        }

        // Pagination
        $perPage = $request->integer('limit', 10);
        $articles = $query->paginate($perPage);

        // Format data response
        $articles->getCollection()->transform(function ($article) {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt ?: strip_tags(substr($article->body, 0, 200)),
                'body' => $article->body,
                'cover_url' => $article->hasMedia('cover') 
                    ? $article->getFirstMediaUrl('cover') 
                    : ($article->image ? asset('storage/' . $article->image) : null),
                'banner_url' => $article->hasMedia('banner') 
                    ? $article->getFirstMediaUrl('banner') 
                    : ($article->banner ? asset('storage/' . $article->banner) : null),
                'source_url' => $article->url,
                'published_at' => $article->published_at ? $article->published_at->toIso8601String() : null,
                'author' => [
                    'name' => $article->author->name ?? 'Anonim',
                ],
                'category' => [
                    'id' => $article->category->id ?? null,
                    'name' => $article->category->name ?? null,
                    'slug' => $article->category->slug ?? null,
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar artikel berhasil diambil.',
            'data' => $articles->items(),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
            ],
        ]);
    }

    /**
     * Get categories list.
     */
    public function getCategories(Request $request): JsonResponse
    {
        $query = Category::withCount(['articles' => function($q) {
            $q->whereHas('status', function($statusQ) {
                $statusQ->where('slug', 'published');
            });
        }]);

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $categories = $query->orderBy('name')->get();

        $formattedCategories = $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'published_articles_count' => $category->articles_count,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil diambil.',
            'data' => $formattedCategories,
        ]);
    }

    /**
     * Get detail of a published article by slug.
     */
    public function getDetail(Request $request): JsonResponse
    {
        $request->validate([
            'slug' => 'required|string',
        ]);

        $article = Article::with(['category', 'author'])
            ->where('slug', $request->input('slug'))
            ->whereHas('status', function ($q) {
                $q->where('slug', 'published');
            })
            ->first();

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan atau belum dipublikasi.',
            ], 404);
        }

        $formattedArticle = [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt ?: strip_tags(substr($article->body, 0, 200)),
            'body' => $article->body,
            'cover_url' => $article->hasMedia('cover') 
                ? $article->getFirstMediaUrl('cover') 
                : ($article->image ? asset('storage/' . $article->image) : null),
            'banner_url' => $article->hasMedia('banner') 
                ? $article->getFirstMediaUrl('banner') 
                : ($article->banner ? asset('storage/' . $article->banner) : null),
            'source_url' => $article->url,
            'published_at' => $article->published_at ? $article->published_at->toIso8601String() : null,
            'author' => [
                'name' => $article->author->name ?? 'Anonim',
            ],
            'category' => [
                'id' => $article->category->id ?? null,
                'name' => $article->category->name ?? null,
                'slug' => $article->category->slug ?? null,
            ],
        ];

        return response()->json([
            'success' => true,
            'message' => 'Detail artikel berhasil diambil.',
            'data' => $formattedArticle,
        ]);
    }
}
