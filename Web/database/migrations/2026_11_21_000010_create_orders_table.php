<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('promotion_code', 50)->nullable();
            $table->decimal('total_amount', 12, 2);

            // Order statuses per BA Section 4.8:
            // PENDING, CONFIRMED, PREPARING, READY_TO_SHIP, SHIPPING, DELIVERED, COMPLETED, CANCELLED, DELIVERY_FAILED
            $table->string('status', 30)->default('PENDING');

            // Payment statuses per BA Section 4.7:
            // UNPAID, PENDING, PAID, FAILED, REFUNDED
            $table->string('payment_status', 30)->default('UNPAID');
            $table->string('payment_method', 30)->default('COD'); // COD, Bank Transfer, Payment Gateway

            // Flower delivery specifics per BA Section 4.6
            $table->string('sender_name', 255)->nullable();
            $table->string('sender_phone', 20)->nullable();
            $table->string('recipient_name', 255);
            $table->string('recipient_phone', 20);
            $table->string('delivery_address', 500);
            $table->date('delivery_date')->nullable(); // e.g. 24/12/2026
            $table->string('delivery_time', 50)->nullable(); // e.g. 17:00–19:00
            $table->text('card_message')->nullable(); // Lời chúc ghi thiệp
            $table->text('note')->nullable(); // Ghi chú giao hàng: gọi trước khi giao

            $table->string('idempotency_key', 100)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
