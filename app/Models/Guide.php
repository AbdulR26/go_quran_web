<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use App\Traits\LogsActivity;

class Guide extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'category',
        'short_description',
        'description',
        'benefits',
        'dalil',
        'source',
        'estimated_time',
        'difficulty',
        'is_featured',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'estimated_time' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Get the steps for the guide, ordered by sort_order ascending.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(GuideStep::class)->orderBy('sort_order', 'asc');
    }
}
