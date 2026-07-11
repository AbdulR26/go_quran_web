<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use App\Repositories\Contracts\GuideRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuideApiController extends Controller
{
    protected GuideRepositoryInterface $guideRepository;

    public function __construct(GuideRepositoryInterface $guideRepository)
    {
        $this->guideRepository = $guideRepository;
    }

    /**
     * Get published guides list with filtering.
     */
    public function getGuides(Request $request): JsonResponse
    {
        $filters = [
            'search' => $request->input('keyword'),
            'type' => $request->input('type'),
            'category' => $request->input('category'),
            'difficulty' => $request->input('difficulty'),
            'status' => 'published', // Only show published guides
        ];

        if ($request->has('is_featured')) {
            $filters['is_featured'] = filter_var($request->input('is_featured'), FILTER_VALIDATE_BOOLEAN);
        }

        $perPage = $request->integer('limit', 10);
        $guides = $this->guideRepository->paginate($perPage, $filters);

        // Format guides list
        $guides->getCollection()->transform(function ($guide) {
            return [
                'id' => $guide->id,
                'title' => $guide->title,
                'slug' => $guide->slug,
                'type' => $guide->type,
                'category' => $guide->category,
                'short_description' => $guide->short_description,
                'thumbnail_url' => $guide->hasMedia('thumbnail') 
                    ? $guide->getFirstMediaUrl('thumbnail') 
                    : null,
                'estimated_time' => $guide->estimated_time,
                'difficulty' => $guide->difficulty,
                'is_featured' => $guide->is_featured,
                'sort_order' => $guide->sort_order,
                'steps_count' => $guide->steps()->count(),
                'created_at' => $guide->created_at->toIso8601String(),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar panduan berhasil diambil.',
            'data' => $guides->items(),
            'meta' => [
                'current_page' => $guides->currentPage(),
                'last_page' => $guides->lastPage(),
                'per_page' => $guides->perPage(),
                'total' => $guides->total(),
            ],
        ]);
    }

    /**
     * Get single guide detail by slug, including steps.
     */
    public function getDetail(Request $request): JsonResponse
    {
        $request->validate([
            'slug' => 'required|string',
        ]);

        $guide = $this->guideRepository->findBySlug($request->input('slug'));

        if (!$guide || $guide->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Panduan tidak ditemukan atau belum diterbitkan.',
            ], 404);
        }

        // Format Steps with media URLs
        $steps = $guide->steps->map(function ($step) {
            return [
                'id' => $step->id,
                'step_number' => $step->step_number,
                'title' => $step->title,
                'description' => $step->description,
                'arabic' => $step->arabic,
                'latin' => $step->latin,
                'translation' => $step->translation,
                'duration' => $step->duration,
                'sort_order' => $step->sort_order,
                'image_url' => $step->hasMedia('step_image') 
                    ? $step->getFirstMediaUrl('step_image') 
                    : null,
                'audio_url' => $step->hasMedia('step_audio') 
                    ? $step->getFirstMediaUrl('step_audio') 
                    : null,
                'video_url' => $step->hasMedia('step_video') 
                    ? $step->getFirstMediaUrl('step_video') 
                    : null,
            ];
        });

        $data = [
            'id' => $guide->id,
            'title' => $guide->title,
            'slug' => $guide->slug,
            'type' => $guide->type,
            'category' => $guide->category,
            'short_description' => $guide->short_description,
            'description' => $guide->description,
            'benefits' => $guide->benefits,
            'dalil' => $guide->dalil,
            'source' => $guide->source,
            'estimated_time' => $guide->estimated_time,
            'difficulty' => $guide->difficulty,
            'is_featured' => $guide->is_featured,
            'thumbnail_url' => $guide->hasMedia('thumbnail') 
                ? $guide->getFirstMediaUrl('thumbnail') 
                : null,
            'steps' => $steps,
            'created_at' => $guide->created_at->toIso8601String(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Detail panduan berhasil diambil.',
            'data' => $data,
        ]);
    }
}
