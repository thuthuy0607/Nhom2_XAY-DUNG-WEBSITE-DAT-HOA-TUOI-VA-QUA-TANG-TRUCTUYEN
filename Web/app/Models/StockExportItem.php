<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockExportItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_export_id',
        'product_id',
        'variant_id',
        'product_sku',
        'product_name',
        'quantity',
        'unit',
        'note',
    ];

    public function stockExport(): BelongsTo
    {
        return $this->belongsTo(StockExport::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
