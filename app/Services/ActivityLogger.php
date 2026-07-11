<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Record an activity log entry.
     *
     * @param string $action
     * @param string|null $description
     * @param Model|null $subject
     * @param array|null $properties
     * @return ActivityLog
     */
    public static function log(string $action, ?string $description = null, ?Model $subject = null, ?array $properties = null): ActivityLog
    {
        // Detect user ID (web session or sanctum token)
        $userId = auth()->id();
        if (!$userId && auth('sanctum')->check()) {
            $userId = auth('sanctum')->id();
        }

        // Determine channel
        $channel = 'web';
        if (Request::is('api/*') || Request::expectsJson()) {
            $channel = 'api';
        }

        // Clean request payload (exclude passwords and files)
        $sensitiveKeys = ['password', 'password_confirmation', '_token', '_method', 'api_token', 'token'];
        $payload = collect(Request::except($sensitiveKeys))
            ->map(function ($value) {
                if (is_object($value) && method_exists($value, 'getClientOriginalName')) {
                    return '[File: ' . $value->getClientOriginalName() . ']';
                }
                return $value;
            })
            ->toArray();

        // Merge payload to properties
        $finalProperties = $properties ?: [];
        if (!empty($payload) && in_array(Request::method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $finalProperties['request_payload'] = $payload;
        }

        // Create log record
        return ActivityLog::create([
            'user_id' => $userId,
            'channel' => $channel,
            'url' => '/' . ltrim(Request::getRequestUri(), '/'),
            'method' => Request::method(),
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject ? $subject->getKey() : null,
            'description' => $description,
            'properties' => !empty($finalProperties) ? $finalProperties : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
