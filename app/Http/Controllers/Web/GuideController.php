<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuideRequest;
use App\Http\Requests\UpdateGuideRequest;
use App\Models\Guide;
use App\Repositories\Contracts\GuideRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GuideController extends Controller
{
    protected GuideRepositoryInterface $guideRepository;

    public function __construct(GuideRepositoryInterface $guideRepository)
    {
        $this->guideRepository = $guideRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Guide::query()->withCount('steps');

            return DataTables::of($query)
                ->addColumn('thumbnail', function (Guide $guide) {
                    $thumbUrl = $guide->hasMedia('thumbnail') 
                        ? $guide->getFirstMediaUrl('thumbnail') 
                        : null;

                    if ($thumbUrl) {
                        return '<img src="' . $thumbUrl . '" alt="Thumbnail" class="thumbnail-img" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">';
                    }
                    return '<div class="thumbnail-img" style="width:50px;height:50px;background:#f3f4f6;border-radius:6px;display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--text-muted);"><i class="bi bi-image"></i></div>';
                })
                ->editColumn('title', function (Guide $guide) {
                    return '<div style="font-weight: 600; color: var(--primary-color);">' . e($guide->title) . '</div>' .
                        '<div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">' .
                        '<i class="bi bi-link-45deg"></i> <code>/guides/' . e($guide->slug) . '</code>' .
                        '</div>';
                })
                ->editColumn('type', function (Guide $guide) {
                    $typeLabels = [
                        'prayer' => 'Sholat',
                        'supplication' => 'Doa',
                        'wudhu' => 'Wudhu',
                        'tayamum' => 'Tayamum',
                        'mandi_wajib' => 'Mandi Wajib',
                        'haji' => 'Haji',
                        'umrah' => 'Umrah',
                        'dzikir' => 'Dzikir',
                    ];
                    $label = $typeLabels[$guide->type] ?? ucfirst($guide->type);
                    return '<span class="badge-count" style="font-size:12px;font-weight:500;background:rgba(99, 102, 241, 0.1);color:rgb(99, 102, 241);">' . e($label) . '</span>';
                })
                ->editColumn('category', function (Guide $guide) {
                    return '<span class="badge-count" style="font-size: 12px; font-weight: 500;">' . e(ucfirst($guide->category)) . '</span>';
                })
                ->addColumn('steps_count', function (Guide $guide) {
                    return '<span class="badge-count" style="font-size: 12px; background: #e0f2fe; color: #0369a1;">' . $guide->steps_count . ' Langkah</span>';
                })
                ->editColumn('difficulty', function (Guide $guide) {
                    $diffClass = [
                        'mudah' => 'success',
                        'sedang' => 'warning',
                        'sulit' => 'danger',
                    ];
                    $class = $diffClass[$guide->difficulty] ?? 'secondary';
                    return '<span class="badge-status badge-' . $class . '">' . e(ucfirst($guide->difficulty)) . '</span>';
                })
                ->editColumn('is_featured', function (Guide $guide) {
                    $checked = $guide->is_featured ? 'checked' : '';
                    if (auth()->user()->hasRole('admin')) {
                        return '<div class="form-check form-switch d-flex justify-content-center">' .
                            '<input class="form-check-input btn-toggle-featured" type="checkbox" data-id="' . $guide->id . '" ' . $checked . ' style="cursor:pointer;">' .
                            '</div>';
                    }
                    return $guide->is_featured 
                        ? '<span class="text-success"><i class="bi bi-star-fill"></i> Ya</span>' 
                        : '<span class="text-muted"><i class="bi bi-star"></i> Tidak</span>';
                })
                ->editColumn('status', function (Guide $guide) {
                    $class = $guide->status === 'published' ? 'published' : 'draft';
                    $label = $guide->status === 'published' ? 'Published' : 'Draft';
                    return '<span class="badge-status badge-' . $class . '">' . $label . '</span>';
                })
                ->addColumn('action', function (Guide $guide) {
                    $btn = '<div class="action-group" style="justify-content: center;">';
                    $btn .= '<a href="' . route('guides.show', $guide->id) . '" class="btn-action btn-show"><i class="bi bi-eye"></i> Detail</a>';
                    $btn .= '<a href="' . route('guides.edit', $guide->id) . '" class="btn-action btn-edit"><i class="bi bi-pencil"></i> Edit</a>';
                    $btn .= '<form action="' . route('guides.destroy', $guide->id) . '" method="POST" style="margin: 0; display: inline-block;">' .
                            csrf_field() . method_field('DELETE') .
                            '<button type="button" class="btn-action btn-delete btn-confirm-delete" data-title="' . e($guide->title) . '"><i class="bi bi-trash"></i> Hapus</button>' .
                            '</form>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['thumbnail', 'title', 'type', 'category', 'steps_count', 'difficulty', 'is_featured', 'status', 'action'])
                ->make(true);
        }

        $stats = [
            'total' => Guide::count(),
            'published' => Guide::where('status', 'published')->count(),
            'draft' => Guide::where('status', 'draft')->count(),
            'featured' => Guide::where('is_featured', true)->count(),
        ];

        return view('guides.index', compact('stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('guides.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGuideRequest $request): RedirectResponse
    {
        $guide = $this->guideRepository->create($request->validated());

        if ($guide->status === 'draft') {
            return redirect()->route('guides.edit', $guide->id)->with('success', 'Panduan berhasil dibuat sebagai draf.');
        }

        return redirect()->route('guides.index')->with('success', 'Panduan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $guide = $this->guideRepository->find($id);

        if (!$guide) {
            abort(404);
        }

        return view('guides.show', compact('guide'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $guide = $this->guideRepository->find($id);

        if (!$guide) {
            abort(404);
        }

        return view('guides.edit', compact('guide'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGuideRequest $request, int $id): RedirectResponse
    {
        $guide = Guide::findOrFail($id);
        
        $guide = $this->guideRepository->update($guide, $request->validated());

        if ($guide->status === 'draft') {
            return redirect()->route('guides.edit', $guide->id)->with('success', 'Panduan berhasil diperbarui sebagai draf.');
        }

        return redirect()->route('guides.index')->with('success', 'Panduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $guide = Guide::findOrFail($id);
        $this->guideRepository->delete($guide);

        return redirect()->route('guides.index')->with('success', 'Panduan berhasil dihapus.');
    }

    /**
     * Toggle the featured status of the guide.
     */
    public function toggleFeatured(int $id): JsonResponse
    {
        $guide = Guide::findOrFail($id);
        $this->guideRepository->toggleFeatured($guide);

        return response()->json([
            'success' => true,
            'message' => 'Status featured berhasil diperbarui.',
            'data' => [
                'is_featured' => $guide->is_featured
            ]
        ]);
    }
}
