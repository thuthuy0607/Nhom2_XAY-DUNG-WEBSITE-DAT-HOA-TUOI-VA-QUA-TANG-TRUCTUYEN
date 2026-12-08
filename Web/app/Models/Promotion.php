<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'starts_at',
        'expires_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Trả về lý do mã không dùng được (null nếu hợp lệ) để báo lỗi chính xác cho khách.
     */
    public function invalidReason(float $subtotal): ?string
    {
        $now = now();

        if (!$this->is_active) {
            return 'Mã giảm giá này hiện không còn hoạt động.';
        }

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return 'Mã giảm giá chưa đến thời gian áp dụng.';
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return 'Mã giảm giá đã hết hạn.';
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'Mã giảm giá đã hết lượt sử dụng.';
        }

        if ($this->min_order_amount && $subtotal < $this->min_order_amount) {
            return 'Đơn hàng chưa đạt mức tối thiểu ' . number_format($this->min_order_amount, 0, ',', '.') . 'đ để áp dụng mã.';
        }

        return null;
    }

    public function isValidFor(float $subtotal): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        if ($this->min_order_amount && $subtotal < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (!$this->isValidFor($subtotal)) {
            return 0.0;
        }

        if ($this->discount_type === 'percent') {
            return round(($subtotal * ($this->discount_value / 100)), 2);
        }

        return min($this->discount_value, $subtotal);
    }
}
