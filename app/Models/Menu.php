<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'reviews_count',
        'is_popular',
        'is_available',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_popular' => 'boolean',
        'is_available' => 'boolean',
    ];

    /**
     * Filter menu by word-prefix matching on the menu name so typed letters
     * match menu names (or words within them) instead of random substrings in descriptions.
     */
    public function scopeSearchByName(Builder $query, ?string $keyword, bool $prioritizeStart = true): Builder
    {
        $normalized = trim((string) preg_replace('/\s+/', ' ', mb_strtolower((string) $keyword)));
        if ($normalized === '') {
            return $query;
        }

        // Strip SQL LIKE wildcards so literal characters don't accidentally match everything.
        $escaped = str_replace(['\\', '%', '_'], '', $normalized);
        if ($escaped === '') {
            return $query->whereRaw('1 = 0');
        }

        $startsWith = $escaped . '%';
        $wordStartsWith = '% ' . $escaped . '%';

        $query->where(function (Builder $q) use ($startsWith, $wordStartsWith) {
            $q->whereRaw('LOWER(name) LIKE ?', [$startsWith])
              ->orWhereRaw('LOWER(name) LIKE ?', [$wordStartsWith]);
        });

        if ($prioritizeStart) {
            $query->orderByRaw('CASE WHEN LOWER(name) LIKE ? THEN 0 ELSE 1 END', [$startsWith]);
        }

        return $query;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getImageAttribute($value)
    {
        if (empty($value)) {
            return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';
        }

        if (preg_match('#^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?/(storage/.+)$#', $value, $matches)) {
            return asset($matches[1]);
        }

        if (str_starts_with($value, 'storage/') || str_starts_with($value, 'menus/')) {
            return asset(str_starts_with($value, 'storage/') ? $value : 'storage/' . $value);
        }

        return $value;
    }
}
