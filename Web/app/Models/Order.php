<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    // Order status constants per BA Section 4.8
    public const STATUS_PENDING = 'PENDING';
    public const STATUS_CONFIRMED = 'CONFIRMED';
    public const STATUS_PREPARING = 'PREPARING';
    public const STATUS_READY_TO_SHIP = 'READY_TO_SHIP';
    public const STATUS_SHIPPING = 'SHIPPING';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';
    public const STATUS_DELIVERY_FAILED = 'DELIVERY_FAILED';

    // Payment status constants per BA Section 4.7
    public const PAYMENT_UNPAID = 'UNPAID';
    public const PAYMENT_PENDING = 'PENDING';
    public const PAYMENT_PAID = 'PAID';
    public const PAYMENT_FAILED = 'FAILED';
    public const PAYMENT_REFUNDED = 'REFUNDED';

    // Delivery status constants for Shipper workflow
    public const DELIVERY_WAITING_PICKUP = 'WAITING_PICKUP';
    public const DELIVERY_PICKED_UP = 'PICKED_UP';
    public const DELIVERY_DELIVERING = 'DELIVERING';
    public const DELIVERY_DELIVERED = 'DELIVERED';
    public const DELIVERY_FAILED = 'FAILED';
    public const DELIVERY_RETURNED = 'RETURNED_TO_WAREHOUSE';

    protected $fillable = [
        'order_code',
        'order_source',
        'user_id',
        'sales_user_id',
        'warehouse_user_id',
        'shipper_id',
        'subtotal',
        'shipping_fee',
        'discount_amount',
        'promotion_code',
        'total_amount',
        'status',
        'stock_reserved',
        'stock_exported',
        'export_requested_at',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'delivery_status',
        'delivery_proof_image',
        'delivery_receiver_name',
        'delivery_failed_reason',
        'return_status',
        'payment_status',
        'payment_method',
        'sender_name',
        'sender_phone',
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'delivery_date',
        'delivery_time',
        'card_message',
        'note',
        'idempotency_key',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'delivery_date' => 'date',
        'stock_reserved' => 'boolean',
        'stock_exported' => 'boolean',
        'export_requested_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salesUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_user_id');
    }

    public function warehouseUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'warehouse_user_id');
    }

    public function shipper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shipper_id');
    }

    public function stockExports(): HasMany
    {
        return $this->hasMany(StockExport::class);
    }

    public function stockImports(): HasMany
    {
        return $this->hasMany(StockImport::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderAddress(): HasOne
    {
        return $this->hasOne(OrderAddress::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class)->orderByDesc('assigned_at')->orderByDesc('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * An order is eligible for product reviews only after successful delivery
     * and never when cancelled, failed, or returned.
     */
    public function isDeliveredForReview(): bool
    {
        if (in_array($this->status, [self::STATUS_CANCELLED, self::STATUS_DELIVERY_FAILED], true)) {
            return false;
        }

        if (in_array($this->delivery_status, [self::DELIVERY_FAILED, self::DELIVERY_RETURNED], true)) {
            return false;
        }

        return $this->delivery_status === self::DELIVERY_DELIVERED
            || in_array($this->status, [self::STATUS_DELIVERED, self::STATUS_COMPLETED], true);
    }

    // Cancellation rule BR11: Đơn đã giao không được tự hủy. Chỉ hủy khi PENDING hoặc CONFIRMED.
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
        ]);
    }

    public static function generateOrderCode(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(bin2hex(random_bytes(2)));
        $count = self::whereDate('created_at', now()->toDateString())->count() + 1;
        return sprintf('FLW%s%04d%s', $date, $count, $random);
    }

    /**
     * Validate that a delivery date is today or later and, for same-day delivery,
     * that the chosen delivery time slot has not already ended in Vietnam timezone.
     */
    public static function isValidDeliverySlotForDate(string $deliveryDate, string $deliveryTime): bool
    {
        $tz = 'Asia/Ho_Chi_Minh';
        $now = now($tz);
        $today = $now->copy()->startOfDay();
        $targetDate = \Carbon\Carbon::parse($deliveryDate, $tz)->startOfDay();

        if ($targetDate->lt($today)) {
            return false;
        }

        if ($targetDate->gt($today)) {
            return true;
        }

        if (preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/', $deliveryTime, $matches)) {
            $slotEnd = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $today->toDateString() . ' ' . $matches[2], $tz);
            return $now->lt($slotEnd);
        }

        return true;
    }
}
