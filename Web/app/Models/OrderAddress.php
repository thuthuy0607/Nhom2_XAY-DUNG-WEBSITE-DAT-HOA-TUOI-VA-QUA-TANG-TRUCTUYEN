<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'sender_name',
        'sender_phone',
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'latitude',
        'longitude',
        'delivery_date',
        'delivery_time',
        'card_message',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
