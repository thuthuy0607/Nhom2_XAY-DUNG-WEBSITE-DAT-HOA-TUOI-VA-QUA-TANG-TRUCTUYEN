<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'size',
        'price',
        'cost_price',
        'stock',
        'reserved_stock',
        'damaged_stock',
        'quality_status',
        'quality_note',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function getAvailableQuantityAttribute(): int
    {
        return max(0, $this->stock);
    }

    public function getPhysicalStockAttribute(): int
    {
        return max(0, (int) $this->stock + (int) $this->reserved_stock);
    }
}
