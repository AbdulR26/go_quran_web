<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GuideStep extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'guide_id',
        'step_number',
        'title',
        'description',
        'arabic',
        'latin',
        'translation',
        'duration',
        'sort_order',
    ];

    protected $casts = [
        'step_number' => 'integer',
        'duration' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Get the guide that owns the step.
     */
    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }
}
