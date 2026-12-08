<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransaction extends Model
{
    use HasFactory;

    public const TYPE_IMPORT = 'import';
    public const TYPE_RETURN_IMPORT = 'return_import';
    public const TYPE_EXPORT = 'export';
    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_REVERSAL = 'reversal';

    protected $fillable = [
        'transaction_code',
        'type',
        'product_id',
        'variant_id',
        'product_sku',
        'product_name',
        'variant_size',
        'quantity_change',
        'before_quantity',
        'after_quantity',
        'before_reserved',
        'after_reserved',
        'unit',
        'unit_cost',
        'reference_type',
        'reference_id',
        'reference_code',
        'status',
        'actor_id',
        'actor_name',
        'approver_id',
        'approver_name',
        'note',
        'transacted_at',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
        'transacted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::deleting(function () {
            throw new \RuntimeException('Không được phép xóa lịch sử giao dịch kho.');
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_IMPORT => 'Nhập kho',
            self::TYPE_RETURN_IMPORT => 'Nhập hoàn hàng',
            self::TYPE_EXPORT => 'Xuất kho',
            self::TYPE_ADJUSTMENT => 'Điều chỉnh kiểm kê',
            self::TYPE_REVERSAL => 'Đảo giao dịch',
            default => $this->type,
        };
    }

    public static function generateCode(string $type): string
    {
        $prefix = match ($type) {
            self::TYPE_IMPORT, self::TYPE_RETURN_IMPORT => 'NK',
            self::TYPE_EXPORT => 'XK',
            self::TYPE_ADJUSTMENT, self::TYPE_REVERSAL => 'DC',
            default => 'GD',
        };
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now()->toDateString())->count() + 1;
        $rand = strtoupper(bin2hex(random_bytes(2)));
        return sprintf('%s%s%03d%s', $prefix, $date, $count, $rand);
    }
}
