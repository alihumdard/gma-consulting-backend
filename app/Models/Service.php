<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations;

    public const CATEGORIES = ['consulting', 'management', 'communication', 'training', 'products'];

    public array $translatable = ['title', 'slug', 'short_description', 'description'];

    protected $fillable = [
        'title', 'slug', 'category', 'short_description', 'description',
        'icon', 'image', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
