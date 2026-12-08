<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'comment',
        'image',
        'seller_reply',
        'is_visible',
        'edited_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_visible' => 'boolean',
        'edited_at' => 'datetime',
    ];

    public const RATING_LABELS = [
        1 => 'Rất không hài lòng',
        2 => 'Không hài lòng',
        3 => 'Bình thường',
        4 => 'Hài lòng',
        5 => 'Rất hài lòng',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function ratingLabel(): string
    {
        return self::RATING_LABELS[(int) $this->rating] ?? 'Hài lòng';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
