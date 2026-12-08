<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('sender_name', 255)->nullable();
            $table->string('sender_phone', 20)->nullable();
            $table->string('recipient_name', 255);
            $table->string('recipient_phone', 20);
            $table->string('delivery_address', 500);
            $table->date('delivery_date')->nullable();
            $table->string('delivery_time', 50)->nullable();
            $table->text('card_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_addresses');
    }
};
