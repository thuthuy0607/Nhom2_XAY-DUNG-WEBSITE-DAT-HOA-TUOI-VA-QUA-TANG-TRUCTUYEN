<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockImport extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const TYPE_SUPPLIER = 'supplier';
    public const TYPE_ORDER_RETURN = 'order_return';

    protected $fillable = [
        'code',
        'import_type',
        'supplier_id',
        'order_id',
        'imported_at',
        'total_amount',
        'status',
        'created_by',
        'approved_by',
        'received_by',
        'approved_at',
        'completed_at',
        'document_ref',
        'document_image',
        'reason',
        'note',
        'reject_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'imported_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class)->withTrashed();
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockImportItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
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
            self::STATUS_APPROVED => 'Đã duyệt (Chờ nhập kho)',
            self::STATUS_COMPLETED => 'Đã hoàn thành',
            self::STATUS_REJECTED => 'Đã từ chối',
            self::STATUS_CANCELLED => 'Đã hủy',
            default => $this->status,
        };
    }

    public static function generateCode(): string
    {
        $date = now()->format('Ymd');
        $count = self::withTrashed()->whereDate('created_at', now()->toDateString())->count() + 1;
        $rand = strtoupper(bin2hex(random_bytes(2)));
        return sprintf('PNK%s%03d%s', $date, $count, $rand);
    }
}
