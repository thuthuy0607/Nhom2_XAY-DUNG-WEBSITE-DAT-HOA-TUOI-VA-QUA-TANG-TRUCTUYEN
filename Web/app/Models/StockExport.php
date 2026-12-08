<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockExport extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const TYPE_ORDER = 'order';
    public const TYPE_DIRECT_SALE = 'direct_sale';
    public const TYPE_TRANSFER = 'transfer';
    public const TYPE_INTERNAL = 'internal';
    public const TYPE_DISPOSAL = 'disposal';

    protected $fillable = [
        'code',
        'export_type',
        'export_reason',
        'order_id',
        'exported_at',
        'status',
        'created_by',
        'approved_by',
        'exported_by',
        'shipper_id',
        'shipper_confirmed_at',
        'recipient_department',
        'approved_at',
        'completed_at',
        'note',
        'reject_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'exported_at' => 'datetime',
        'shipper_confirmed_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockExportItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function exporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exported_by');
    }

    public function shipper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shipper_id');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Nháp',
            self::STATUS_PENDING => 'Chờ xác nhận',
            self::STATUS_APPROVED => 'Đã duyệt (Chờ xuất kho)',
            self::STATUS_COMPLETED => 'Đã hoàn thành',
            self::STATUS_REJECTED => 'Đã từ chối',
            self::STATUS_CANCELLED => 'Đã hủy',
            default => $this->status,
        };
    }

    public function exportTypeLabel(): string
    {
        return match ($this->export_type) {
            self::TYPE_ORDER => 'Xuất giao cho khách',
            self::TYPE_DIRECT_SALE => 'Xuất bán trực tiếp',
            self::TYPE_TRANSFER => 'Xuất chuyển kho',
            self::TYPE_INTERNAL => 'Xuất sử dụng nội bộ',
            self::TYPE_DISPOSAL => 'Xuất hủy hàng hư hỏng',
            default => $this->export_type,
        };
    }

    public static function generateCode(): string
    {
        $date = now()->format('Ymd');
        $count = self::withTrashed()->whereDate('created_at', now()->toDateString())->count() + 1;
        $rand = strtoupper(bin2hex(random_bytes(2)));
        return sprintf('PXK%s%03d%s', $date, $count, $rand);
    }
}
