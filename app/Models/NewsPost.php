<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class NewsPost extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'slug', 'excerpt', 'body'];

    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'cover_image', 'category', 'published_at', 'is_published'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_published' => 'boolean'];
    }

    /** Published and with a publish date that has passed. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }
}
