<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAudit extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'code',
        'audited_at',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'reason',
        'note',
        'evidence_image',
        'reject_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'audited_at' => 'datetime',
        'approved_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(StockAuditItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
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
            self::STATUS_APPROVED => 'Đã xác nhận điều chỉnh',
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
        return sprintf('PKK%s%03d%s', $date, $count, $rand);
    }
}
