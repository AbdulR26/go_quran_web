<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleStatus;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        if ($request->ajax()) {
            if ($user->hasRole('admin')) {
                $query = Article::with(['category', 'status', 'author']);
            } else {
                $query = Article::with(['category', 'status', 'author'])
                    ->where('user_id', $user->id);
            }

            return DataTables::of($query)
                ->addColumn('cover', function (Article $article) {
                    $coverUrl = $article->hasMedia('cover') 
                        ? $article->getFirstMediaUrl('cover') 
                        : ($article->image ? asset('storage/' . $article->image) : null);

                    if ($coverUrl) {
                        return '<img src="' . $coverUrl . '" alt="Cover" class="thumbnail-img">';
                    }
                    return '<div class="thumbnail-img" style="display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--text-muted);"><i class="bi bi-image"></i></div>';
                })
                ->editColumn('title', function (Article $article) {
                    return '<div style="font-weight: 600; color: var(--primary-color);">' . e($article->title) . '</div>' .
                        '<div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">' .
                        '<i class="bi bi-link-45deg"></i> <code>/articles/' . e($article->slug) . '</code>' .
                        '</div>';
                })
                ->addColumn('category', function (Article $article) {
                    return '<span class="badge-count" style="font-size: 12px; font-weight: 500;">' . e($article->category->name ?? 'Tanpa Kategori') . '</span>';
                })
                ->addColumn('author', function (Article $article) {
                    return '<span style="font-weight: 500;">' . e($article->author->name ?? 'Anonim') . '</span>';
                })
                ->addColumn('status', function (Article $article) {
                    $statusSlug = $article->status ? $article->status->slug : 'draft';
                    $statusName = $article->status ? $article->status->name : 'Draft';
                    return '<span class="badge-status badge-' . $statusSlug . '">' . e($statusName) . '</span>';
                })
                ->editColumn('updated_at', function (Article $article) {
                    return $article->updated_at->format('d M Y, H:i');
                })
                ->addColumn('action', function (Article $article) {
                    $btn = '<div class="action-group" style="justify-content: center;">';
                    // Detail
                    $btn .= '<a href="' . route('articles.show', $article->slug) . '" class="btn-action btn-show"><i class="bi bi-eye"></i> Detail</a>';
                    // Edit
                    $btn .= '<a href="' . route('articles.edit', $article->slug) . '" class="btn-action btn-edit"><i class="bi bi-pencil"></i> Edit</a>';
                    // Delete
                    $btn .= '<form action="' . route('articles.destroy', $article->slug) . '" method="POST" style="margin: 0;">' .
                            csrf_field() . method_field('DELETE') .
                            '<button type="button" class="btn-action btn-delete btn-confirm-delete" data-title="' . e($article->title) . '"><i class="bi bi-trash"></i> Hapus</button>' .
                            '</form>';

                    // Approve / Reject
                    if (auth()->user()->hasRole('admin') && $article->status && $article->status->slug === 'pending') {
                        $btn .= '<form action="' . route('articles.approve', $article->slug) . '" method="POST" style="margin: 0;">' .
                                csrf_field() . method_field('PATCH') .
                                '<button type="button" class="btn-action btn-approve btn-confirm-approve" data-title="' . e($article->title) . '" title="Setujui dan Diterbitkan"><i class="bi bi-check-lg"></i> Setuju</button>' .
                                '</form>';
                        $btn .= '<form action="' . route('articles.reject', $article->slug) . '" method="POST" style="margin: 0;">' .
                                csrf_field() . method_field('PATCH') .
                                '<button type="button" class="btn-action btn-reject btn-confirm-reject" data-title="' . e($article->title) . '" title="Tolak Artikel"><i class="bi bi-x-lg"></i> Tolak</button>' .
                                '</form>';
                    }

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['cover', 'title', 'category', 'author', 'status', 'action'])
                ->make(true);
        }

        if ($user->hasRole('admin')) {
            $totalCount = Article::count();
            $pendingCount = Article::whereHas('status', function($q) { $q->where('slug', 'pending'); })->count();
            $publishedCount = Article::whereHas('status', function($q) { $q->where('slug', 'published'); })->count();
            $draftCount = Article::whereHas('status', function($q) { $q->where('slug', 'draft'); })->count();
        } else {
            $totalCount = Article::where('user_id', $user->id)->count();
            $pendingCount = Article::where('user_id', $user->id)->whereHas('status', function($q) { $q->where('slug', 'pending'); })->count();
            $publishedCount = Article::where('user_id', $user->id)->whereHas('status', function($q) { $q->where('slug', 'published'); })->count();
            $draftCount = Article::where('user_id', $user->id)->whereHas('status', function($q) { $q->where('slug', 'draft'); })->count();
        }

        return view('articles.index', compact('totalCount', 'pendingCount', 'publishedCount', 'draftCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $statuses = ArticleStatus::whereIn('slug', ['draft', 'pending'])->get();

        return view('articles.create', compact('categories', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=300,min_height=300',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=800,min_height=300',
            'url' => 'nullable|url|max:255',
            'status' => 'required|string|exists:article_statuses,slug',
        ]);

        // Generate unique slug
        $slug = Str::slug($request->title);
        $count = Article::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        // Get Status
        $status = ArticleStatus::where('slug', $request->status)->first();

        $article = Article::create([
            'category_id' => $request->category_id,
            'article_status_id' => $status->id ?? null,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'body' => $request->body,
            'url' => $request->url,
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        // Upload to Spatie Media Library
        $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';
        
        // Handle Cover Image
        if ($request->hasFile('image')) {
            $article->addMedia($request->file('image'))->toMediaCollection('cover', $disk);
        } elseif ($request->filled('image_ai')) {
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->input('image_ai'));
            if ($mediaItem) {
                $mediaItem->move($article, 'cover', $disk);
            }
        } else {
            // Generate using Gemini AI
            $prompt = "A beautiful and minimal abstract illustration/graphic for a category article about: {$article->title}. Professional digital art, high quality, clean, modern design, square aspect ratio.";
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, '1:1', $article->title);
            if ($imageData) {
                $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);
                $article->addMedia($tempFile)->toMediaCollection('cover', $disk);
                @unlink($tempFile);
            }
        }

        // Handle Banner Image
        if ($request->hasFile('banner')) {
            $article->addMedia($request->file('banner'))->toMediaCollection('banner', $disk);
        } elseif ($request->filled('banner_ai')) {
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->input('banner_ai'));
            if ($mediaItem) {
                $mediaItem->move($article, 'banner', $disk);
            }
        } else {
            // Generate using Gemini AI
            $prompt = "A beautiful widescreen landscape abstract background/illustration for an article titled: {$article->title}. Clean design, minimal aesthetic, modern color palette, 16:9 ratio.";
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, '16:9', $article->title);
            if ($imageData) {
                $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);
                $article->addMedia($tempFile)->toMediaCollection('banner', $disk);
                @unlink($tempFile);
            }
        }

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article): View
    {
        $user = auth()->user();

        // Security check
        if (!$user->hasRole('admin') && $article->user_id !== $user->id) {
            $publishedStatus = ArticleStatus::where('slug', 'published')->first();
            if (!$article->article_status_id || $article->article_status_id !== $publishedStatus->id) {
                abort(403, 'Anda tidak memiliki akses ke artikel ini.');
            }
        }

        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article): View
    {
        $user = auth()->user();

        if (!$user->hasRole('admin') && $article->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit artikel ini.');
        }

        $categories = Category::orderBy('name')->get();
        
        if ($user->hasRole('admin')) {
            $statuses = ArticleStatus::all();
        } else {
            $statuses = ArticleStatus::whereIn('slug', ['draft', 'pending'])->get();
        }

        return view('articles.edit', compact('article', 'categories', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $user = auth()->user();

        if (!$user->hasRole('admin') && $article->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui artikel ini.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=300,min_height=300',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048|dimensions:min_width=800,min_height=300',
            'url' => 'nullable|url|max:255',
            'status' => 'required|string|exists:article_statuses,slug',
        ]);

        // Generate slug if title changes
        $slug = $article->slug;
        if ($request->title !== $article->title) {
            $slug = Str::slug($request->title);
            $count = Article::where('slug', 'like', $slug . '%')->where('id', '!=', $article->id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . time();
            }
        }

        $status = ArticleStatus::where('slug', $request->status)->first();

        // Admin publish handling
        $publishedAt = $article->published_at;
        if ($request->status === 'published' && !$publishedAt) {
            $publishedAt = now();
        } elseif ($request->status !== 'published') {
            $publishedAt = null;
        }

        $article->update([
            'category_id' => $request->category_id,
            'article_status_id' => $status->id ?? $article->article_status_id,
            'title' => $request->title,
            'slug' => $slug,
            'excerpt' => $request->excerpt,
            'body' => $request->body,
            'url' => $request->url,
            'published_at' => $publishedAt,
        ]);

        // Upload to Spatie Media Library
        $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';
        
        // Handle Cover Image
        if ($request->hasFile('image')) {
            $article->clearMediaCollection('cover');
            $article->addMedia($request->file('image'))->toMediaCollection('cover', $disk);
        } elseif ($request->filled('image_ai')) {
            $article->clearMediaCollection('cover');
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->input('image_ai'));
            if ($mediaItem) {
                $mediaItem->move($article, 'cover', $disk);
            }
        } elseif (!$article->hasMedia('cover') && !$article->image) {
            // Generate using Gemini AI
            $prompt = "A beautiful and minimal abstract illustration/graphic for a category article about: {$article->title}. Professional digital art, high quality, clean, modern design, square aspect ratio.";
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, '1:1', $article->title);
            if ($imageData) {
                $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);
                $article->addMedia($tempFile)->toMediaCollection('cover', $disk);
                @unlink($tempFile);
            }
        }

        // Handle Banner Image
        if ($request->hasFile('banner')) {
            $article->clearMediaCollection('banner');
            $article->addMedia($request->file('banner'))->toMediaCollection('banner', $disk);
        } elseif ($request->filled('banner_ai')) {
            $article->clearMediaCollection('banner');
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find($request->input('banner_ai'));
            if ($mediaItem) {
                $mediaItem->move($article, 'banner', $disk);
            }
        } elseif (!$article->hasMedia('banner') && !$article->banner) {
            // Generate using Gemini AI
            $prompt = "A beautiful widescreen landscape abstract background/illustration for an article titled: {$article->title}. Clean design, minimal aesthetic, modern color palette, 16:9 ratio.";
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, '16:9', $article->title);
            if ($imageData) {
                $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);
                $article->addMedia($tempFile)->toMediaCollection('banner', $disk);
                @unlink($tempFile);
            }
        }

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $user = auth()->user();

        if (!$user->hasRole('admin') && $article->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus artikel ini.');
        }

        // Delete images
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        if ($article->banner) {
            Storage::disk('public')->delete($article->banner);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Approve article (Admin only).
     */
    public function approve(Article $article): RedirectResponse
    {
        $publishedStatus = ArticleStatus::where('slug', 'published')->first();
        
        $article->update([
            'article_status_id' => $publishedStatus->id,
            'published_at' => now(),
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil disetujui dan diterbitkan.');
    }

    /**
     * Reject article (Admin only).
     */
    public function reject(Article $article): RedirectResponse
    {
        $rejectedStatus = ArticleStatus::where('slug', 'rejected')->first();
        
        $article->update([
            'article_status_id' => $rejectedStatus->id,
            'published_at' => null,
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel telah ditolak.');
    }
}
