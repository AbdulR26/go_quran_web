<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Guide;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the landing page with articles and guides.
     */
    public function index(): View
    {
        // Fetch published articles (latest 6)
        $articles = Article::whereHas('status', function ($query) {
            $query->where('slug', 'published');
        })
        ->with(['category', 'author'])
        ->latest('published_at')
        ->take(6)
        ->get();

        // Fetch published guides (latest 6)
        $guides = Guide::where('status', 'published')
        ->latest()
        ->take(6)
        ->get();

        return view('landing.index', compact('articles', 'guides'));
    }

    /**
     * Display a specific article to the public.
     */
    public function showArticle(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->whereHas('status', function ($query) {
                $query->where('slug', 'published');
            })
            ->firstOrFail();

        // Fetch other latest articles for sidebar recommendation
        $latestArticles = Article::where('id', '!=', $article->id)
            ->whereHas('status', function ($query) {
                $query->where('slug', 'published');
            })
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('landing.articles.show', compact('article', 'latestArticles'));
    }

    /**
     * Display a specific guide to the public.
     */
    public function showGuide(int $id): View
    {
        $guide = Guide::where('id', $id)
            ->where('status', 'published')
            ->firstOrFail();

        return view('landing.guides.show', compact('guide'));
    }
}
