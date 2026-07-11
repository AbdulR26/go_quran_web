<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Upload media file to Cloudflare R2 (or fallback to public disk if R2 is not configured).
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|image|mimes:jpeg,png,jpg,webp,gif|max:5120', // max 5MB
            'folder' => 'nullable|string|max:50',
        ]);

        if (!$request->file('file')->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak valid atau rusak.',
            ], 400);
        }

        $file = $request->file('file');
        $folder = $request->input('folder', 'media');
        
        // Sanitize folder name
        $folder = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder);
        $folder = trim($folder, '/');
        if (empty($folder)) {
            $folder = 'media';
        }

        try {
            // Determine storage disk
            $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';

            // Get target model to attach media to (fallback to first User/Admin if not logged in)
            $model = auth()->user() ?? \App\Models\User::first();
            if (!$model) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengunggah: Tidak ada pengguna terdaftar untuk dihubungkan.',
                ], 500);
            }

            // Upload via Spatie Media Library
            $media = $model->addMedia($file)
                ->toMediaCollection($folder, $disk);

            return response()->json([
                'success' => true,
                'message' => 'Media berhasil diunggah menggunakan Spatie Media Library.',
                'data' => [
                    'filename' => $media->file_name,
                    'path' => $media->id . '/' . $media->file_name,
                    'url' => $media->getUrl(),
                    'storage_disk' => $disk,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah media: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate image via Gemini AI and save as temp media.
     */
    public function generateAi(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:cover,banner',
        ]);

        $title = $request->input('title');
        $type = $request->input('type');
        $aspectRatio = $type === 'cover' ? '1:1' : '16:9';

        // Prompt design
        if ($type === 'cover') {
            $prompt = "A beautiful and minimal abstract illustration/graphic for a category article about: {$title}. Professional digital art, high quality, clean, modern design, square aspect ratio.";
        } else {
            $prompt = "A beautiful widescreen landscape abstract background/illustration for an article titled: {$title}. Clean design, minimal aesthetic, modern color palette, 16:9 ratio.";
        }

        try {
            $imageData = \App\Services\GeminiImageService::generateImage($prompt, $aspectRatio, $title);

            if (empty($imageData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghasilkan gambar melalui AI Gemini atau fallback lokal.',
                ], 500);
            }

            // Create temporary file
            $tempFile = \App\Services\GeminiImageService::createTempFile($imageData);

            // Determine storage disk
            $disk = env('R2_ACCESS_KEY_ID') ? 'r2' : 'public';

            // Get target model
            $model = auth()->user() ?? \App\Models\User::first();
            if (!$model) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengunggah: Tidak ada pengguna terdaftar untuk dihubungkan.',
                ], 500);
            }

            // Save via Spatie Media Library
            $media = $model->addMedia($tempFile)
                ->toMediaCollection('temp_ai', $disk);

            // Clean up temp file
            @unlink($tempFile);

            return response()->json([
                'success' => true,
                'message' => 'Gambar AI berhasil dibuat.',
                'data' => [
                    'media_id' => $media->id,
                    'url' => $media->getUrl(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses gambar AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}
