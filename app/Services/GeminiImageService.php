<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiImageService
{
    /**
     * Generate image binary data using Gemini API (Imagen 4) with fallback.
     *
     * @param string $prompt
     * @param string $aspectRatio '1:1' or '16:9'
     * @param string $title Reference title for fallback gradient generation
     * @return string Binary image data
     */
    public static function generateImage(string $prompt, string $aspectRatio = '1:1', string $title = 'Untitled'): string
    {
        $apiKey = env('AI_API_KEY') ?: env('GEMINI_API_KEY');

        if (!$apiKey) {
            Log::warning('Gemini AI Image Generation: API key is not set. Using beautiful fallback.');
            return self::generateFallbackImage($title, $aspectRatio);
        }

        $model = env('AI_IMAGE_MODEL', 'imagen-4.0-generate-001');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:predict?key={$apiKey}";

        try {
            $response = Http::timeout(25)->post($url, [
                'instances' => [
                    [
                        'prompt' => $prompt,
                    ],
                ],
                'parameters' => [
                    'sampleCount' => 1,
                    'aspectRatio' => $aspectRatio,
                    'outputMimeType' => 'image/jpeg',
                ],
            ]);

            if ($response->failed()) {
                Log::warning('Gemini Imagen API failed (' . $response->status() . '). Using beautiful fallback.');
                return self::generateFallbackImage($title, $aspectRatio);
            }

            $data = $response->json();
            $base64 = $data['predictions'][0]['bytesBase64Encoded'] ?? null;

            if (!$base64) {
                Log::warning('Gemini Imagen API response missing bytesBase64Encoded. Using beautiful fallback.');
                return self::generateFallbackImage($title, $aspectRatio);
            }

            $decoded = base64_decode($base64);

            // Check size constraint: max 1.5MB
            $maxSize = 1.5 * 1024 * 1024;
            if (strlen($decoded) > $maxSize) {
                Log::warning('Generated image size (' . strlen($decoded) . ' bytes) exceeds 1.5MB. Using beautiful fallback.');
                return self::generateFallbackImage($title, $aspectRatio);
            }

            return $decoded;

        } catch (\Exception $e) {
            Log::warning('Exception in GeminiImageService: ' . $e->getMessage() . '. Using beautiful fallback.');
            return self::generateFallbackImage($title, $aspectRatio);
        }
    }

    /**
     * Get search keywords from title using Gemini Free text model.
     *
     * @param string $title
     * @return string Keywords (comma separated)
     */
    public static function getKeywordsFromTitle(string $title): string
    {
        $apiKey = env('AI_API_KEY') ?: env('GEMINI_API_KEY');
        if (!$apiKey) {
            return 'islamic,quran';
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        try {
            $response = Http::timeout(10)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "Analyze this Indonesian article title: \"{$title}\". Give me 2 simple, relevant English keywords for finding a matching photo on Flickr (must relate to Islamic topics if title is religious, otherwise general). Return ONLY the keywords, lowercase, separated by commas. Do not write anything else. Example: quran,book"
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $keywords = trim(strtolower($text));
                
                // Sanitize keywords (only allow letters, numbers, commas)
                $keywords = preg_replace('/[^a-z0-9,]/', '', $keywords);
                
                return $keywords ?: 'islamic,quran';
            }
        } catch (\Exception $e) {
            Log::warning('Failed to get keywords from Gemini Flash: ' . $e->getMessage());
        }

        return 'islamic,quran';
    }

    /**
     * Generate a beautiful fallback image (loremflickr search or local GD gradient).
     *
     * @param string $title
     * @param string $aspectRatio
     * @return string Binary image data
     */
    public static function generateFallbackImage(string $title, string $aspectRatio = '1:1'): string
    {
        $width = $aspectRatio === '1:1' ? 600 : 1200;
        $height = $aspectRatio === '1:1' ? 600 : 450;

        // Fallback 1: Try LoremFlickr using Gemini-analyzed keywords (Free & Matches Title!)
        try {
            $keywords = self::getKeywordsFromTitle($title);
            Log::info("Generating fallback image using keywords: " . $keywords);
            
            // Fetch image from loremflickr (public flickr search)
            $imageUrl = "https://loremflickr.com/{$width}/{$height}/{$keywords}";
            $response = Http::timeout(15)->get($imageUrl);
            
            if ($response->successful() && strlen($response->body()) > 5000) {
                return $response->body();
            }
        } catch (\Exception $e) {
            Log::warning('LoremFlickr download failed: ' . $e->getMessage());
        }

        // Fallback 2: Local GD abstract gradient (Offline & Never Fails)
        if (extension_loaded('gd')) {
            try {
                $im = imagecreatetruecolor($width, $height);
                if ($im) {
                    $hash = md5($title);
                    $r1 = hexdec(substr($hash, 0, 2)) % 180 + 50;
                    $g1 = hexdec(substr($hash, 2, 2)) % 180 + 50;
                    $b1 = hexdec(substr($hash, 4, 2)) % 180 + 50;

                    $r2 = hexdec(substr($hash, 6, 2)) % 180 + 50;
                    $g2 = hexdec(substr($hash, 8, 2)) % 180 + 50;
                    $b2 = hexdec(substr($hash, 10, 2)) % 180 + 50;

                    // Draw gradient
                    for ($y = 0; $y < $height; $y++) {
                        for ($x = 0; $x < $width; $x++) {
                            $ratio = ($x + $y) / ($width + $height);
                            $r = intval($r1 + ($r2 - $r1) * $ratio);
                            $g = intval($g1 + ($g2 - $g1) * $ratio);
                            $b = intval($b1 + ($b2 - $b1) * $ratio);
                            
                            $color = imagecolorallocate($im, $r, $g, $b);
                            imagesetpixel($im, $x, $y, $color);
                        }
                    }

                    // Draw abstract circles
                    imagealphablending($im, true);
                    for ($i = 0; $i < 3; $i++) {
                        $cx = hexdec(substr($hash, 12 + $i*4, 2)) % $width;
                        $cy = hexdec(substr($hash, 14 + $i*4, 2)) % $height;
                        $radius = hexdec(substr($hash, 16 + $i*4, 2)) % ($width / 3) + ($width / 6);
                        
                        $ar = hexdec(substr($hash, 18 + $i*4, 2)) % 180 + 50;
                        $ag = hexdec(substr($hash, 20 + $i*4, 2)) % 180 + 50;
                        $ab = hexdec(substr($hash, 22 + $i*4, 2)) % 180 + 50;
                        
                        $alphaColor = imagecolorallocatealpha($im, $ar, $ag, $ab, 80);
                        imagefilledellipse($im, $cx, $cy, $radius * 2, $radius * 2, $alphaColor);
                    }

                    ob_start();
                    imagejpeg($im, null, 90);
                    $imageData = ob_get_clean();
                    imagedestroy($im);

                    return $imageData;
                }
            } catch (\Exception $e) {
                // Fail silently
            }
        }

        // Fallback 3: Return a simple solid colored 1x1 pixel image data
        return base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
    }

    /**
     * Helper to create a temporary file from binary image data.
     *
     * @param string $binaryData
     * @return string Temporary file path
     */
    public static function createTempFile(string $binaryData): string
    {
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $tempFilePath = $tempDir . '/' . uniqid('gemini_') . '.jpg';
        file_put_contents($tempFilePath, $binaryData);
        return $tempFilePath;
    }
}
