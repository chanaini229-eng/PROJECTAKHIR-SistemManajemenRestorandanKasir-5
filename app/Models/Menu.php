<?php

namespace App\Models;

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
        'rating',
        'reviews_count',
        'is_popular',
        'is_available',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'rating' => 'float',
        'is_popular' => 'boolean',
        'is_available' => 'boolean',
    ];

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
