<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'occasion',
        'color',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function visibleReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_visible', true)->latest();
    }

    /**
     * Compute real-time review summary from visible reviews in database.
     */
    public function reviewStats(): array
    {
        $baseQuery = $this->visibleReviews();
        $total = (int) (clone $baseQuery)->count();
        $avg = $total > 0 ? round((float) (clone $baseQuery)->avg('rating'), 1) : 0.0;

        $rawCounts = (clone $baseQuery)
            ->reorder()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $breakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($rawCounts[$star] ?? 0);
            $breakdown[$star] = [
                'count' => $count,
                'percent' => $total > 0 ? (int) round(($count / $total) * 100) : 0,
            ];
        }

        return [
            'average' => $avg,
            'average_formatted' => number_format($avg, 1),
            'total' => $total,
            'breakdown' => $breakdown,
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getTotalStockAttribute(): int
    {
        return $this->variants->sum('stock');
    }
}
