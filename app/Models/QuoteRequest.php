<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteRequest extends Model
{
    public const STATUSES = ['new', 'in_progress', 'quoted', 'closed'];

    protected $fillable = [
        'reference', 'full_name', 'email', 'phone', 'organization', 'location',
        'service_id', 'product_category_id', 'details', 'timeline', 'budget_range',
        'lang', 'status', 'internal_note', 'ip',
    ];

    protected $hidden = ['ip'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(QuoteRequestFile::class);
    }

    /** Next reference for the current year, e.g. QT-2026-001. Call inside a transaction. */
    public static function nextReference(): string
    {
        $prefix = 'QT-'.now()->year.'-';
        $last = static::where('reference', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('reference')
            ->value('reference');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
