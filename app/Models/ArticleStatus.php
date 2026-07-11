<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleStatus extends Model
{
    use HasFactory;

    protected $table = 'article_statuses';

    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'article_status_id');
    }
}
