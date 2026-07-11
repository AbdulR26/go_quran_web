<?php

namespace App\Traits;

use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    /**
     * Boot the LogsActivity trait for the model.
     */
    protected static function bootLogsActivity(): void
    {
        // Created Event
        static::created(function (Model $model) {
            $modelName = class_basename($model);
            $subjectTitle = $model->title ?? $model->name ?? 'ID ' . $model->getKey();
            
            ActivityLogger::log(
                'create',
                "Membuat {$modelName} baru: \"{$subjectTitle}\"",
                $model,
                $model->toArray()
            );
        });

        // Updated Event
        static::updated(function (Model $model) {
            $modelName = class_basename($model);
            $subjectTitle = $model->title ?? $model->name ?? 'ID ' . $model->getKey();
            
            // Compare dirty changes
            $dirty = $model->getDirty();
            $original = [];
            foreach (array_keys($dirty) as $key) {
                if ($key === 'updated_at') continue;
                $original[$key] = $model->getOriginal($key);
            }
            
            // Remove updated_at from dirty logging
            unset($dirty['updated_at']);

            // Only log if something actually changed besides updated_at
            if (count($dirty) > 0) {
                ActivityLogger::log(
                    'update',
                    "Mengubah {$modelName}: \"{$subjectTitle}\"",
                    $model,
                    [
                        'old' => $original,
                        'new' => $dirty
                    ]
                );
            }
        });

        // Deleted Event
        static::deleted(function (Model $model) {
            $modelName = class_basename($model);
            $subjectTitle = $model->title ?? $model->name ?? 'ID ' . $model->getKey();
            
            ActivityLogger::log(
                'delete',
                "Menghapus {$modelName}: \"{$subjectTitle}\"",
                $model,
                $model->toArray()
            );
        });
    }
}
