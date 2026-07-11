<?php

namespace App\Repositories\Eloquent;

use App\Models\Guide;
use App\Repositories\Contracts\GuideRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class GuideRepository implements GuideRepositoryInterface
{
    public function all(): Collection
    {
        return Guide::orderBy('sort_order')->orderBy('title')->get();
    }

    public function paginate(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = Guide::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['difficulty'])) {
            $query->where('difficulty', $filters['difficulty']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    public function find(int $id): ?Guide
    {
        return Guide::with('steps')->find($id);
    }

    public function findBySlug(string $slug): ?Guide
    {
        return Guide::with('steps')->where('slug', $slug)->first();
    }

    public function create(array $data): Guide
    {
        // Generate slug
        $slug = Str::slug($data['title']);
        $count = Guide::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        $guide = Guide::create([
            'title' => $data['title'],
            'slug' => $slug,
            'type' => $data['type'],
            'category' => $data['category'],
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'benefits' => $data['benefits'] ?? null,
            'dalil' => $data['dalil'] ?? null,
            'source' => $data['source'] ?? null,
            'estimated_time' => $data['estimated_time'] ?? null,
            'difficulty' => $data['difficulty'] ?? 'mudah',
            'is_featured' => filter_var($data['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'sort_order' => $data['sort_order'] ?? 0,
            'status' => $data['status'] ?? 'draft',
        ]);

        // Handle Thumbnail
        $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';
        if (request()->hasFile('image')) {
            $guide->addMedia(request()->file('image'))->toMediaCollection('thumbnail', $disk);
        } elseif (request()->filled('image_ai')) {
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find(request()->input('image_ai'));
            if ($mediaItem) {
                $mediaItem->move($guide, 'thumbnail', $disk);
            }
        } else {
            // AI Fallback
            $prompt = "A beautiful and minimal abstract illustration/graphic representing Islamic guide: {$guide->title}. Professional digital art, high quality, square ratio.";
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, '1:1', $guide->title);
            if ($imageData) {
                $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);
                $guide->addMedia($tempFile)->toMediaCollection('thumbnail', $disk);
                @unlink($tempFile);
            }
        }

        // Handle Steps
        if (!empty($data['steps'])) {
            $this->syncSteps($guide, $data['steps']);
        }

        return $guide;
    }

    public function update(Guide $guide, array $data): Guide
    {
        // Handle slug change if title updated
        $slug = $guide->slug;
        if ($data['title'] !== $guide->title) {
            $slug = Str::slug($data['title']);
            $count = Guide::where('slug', 'like', $slug . '%')->where('id', '!=', $guide->id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . time();
            }
        }

        $guide->update([
            'title' => $data['title'],
            'slug' => $slug,
            'type' => $data['type'],
            'category' => $data['category'],
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'benefits' => $data['benefits'] ?? null,
            'dalil' => $data['dalil'] ?? null,
            'source' => $data['source'] ?? null,
            'estimated_time' => $data['estimated_time'] ?? null,
            'difficulty' => $data['difficulty'] ?? 'mudah',
            'is_featured' => filter_var($data['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'sort_order' => $data['sort_order'] ?? 0,
            'status' => $data['status'] ?? 'draft',
        ]);

        // Handle Thumbnail
        $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';
        if (request()->hasFile('image')) {
            $guide->clearMediaCollection('thumbnail');
            $guide->addMedia(request()->file('image'))->toMediaCollection('thumbnail', $disk);
        } elseif (request()->filled('image_ai')) {
            $guide->clearMediaCollection('thumbnail');
            $mediaItem = \Spatie\MediaLibrary\MediaCollections\Models\Media::find(request()->input('image_ai'));
            if ($mediaItem) {
                $mediaItem->move($guide, 'thumbnail', $disk);
            }
        }

        // Handle Steps
        if (isset($data['steps'])) {
            $this->syncSteps($guide, $data['steps']);
        }

        return $guide;
    }

    public function delete(Guide $guide): bool
    {
        return $guide->delete(); // Soft deletes
    }

    public function toggleFeatured(Guide $guide): bool
    {
        return $guide->update([
            'is_featured' => !$guide->is_featured
        ]);
    }

    /**
     * Synchronize guide steps.
     */
    protected function syncSteps(Guide $guide, array $stepsData)
    {
        $incomingStepIds = [];
        $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';

        foreach ($stepsData as $index => $stepVal) {
            $stepId = $stepVal['id'] ?? null;
            
            $stepData = [
                'step_number' => $stepVal['step_number'] ?? ($index + 1),
                'title' => $stepVal['title'],
                'description' => $stepVal['description'] ?? null,
                'arabic' => $stepVal['arabic'] ?? null,
                'latin' => $stepVal['latin'] ?? null,
                'translation' => $stepVal['translation'] ?? null,
                'duration' => $stepVal['duration'] ?? null,
                'sort_order' => $stepVal['sort_order'] ?? ($index + 1),
            ];

            if ($stepId) {
                $step = $guide->steps()->find($stepId);
                if ($step) {
                    $step->update($stepData);
                    $incomingStepIds[] = $step->id;
                } else {
                    $step = $guide->steps()->create($stepData);
                    $incomingStepIds[] = $step->id;
                }
            } else {
                $step = $guide->steps()->create($stepData);
                $incomingStepIds[] = $step->id;
            }

            // Handle step media files
            if (request()->hasFile("steps.{$index}.image")) {
                $step->clearMediaCollection('step_image');
                $step->addMedia(request()->file("steps.{$index}.image"))
                    ->toMediaCollection('step_image', $disk);
            }
            if (request()->hasFile("steps.{$index}.audio")) {
                $step->clearMediaCollection('step_audio');
                $step->addMedia(request()->file("steps.{$index}.audio"))
                    ->toMediaCollection('step_audio', $disk);
            }
            if (request()->hasFile("steps.{$index}.video")) {
                $step->clearMediaCollection('step_video');
                $step->addMedia(request()->file("steps.{$index}.video"))
                    ->toMediaCollection('step_video', $disk);
            }
        }

        // Delete steps no longer in the request list
        $guide->steps()->whereNotIn('id', $incomingStepIds)->get()->each(function($step) {
            $step->delete();
        });
    }
}
