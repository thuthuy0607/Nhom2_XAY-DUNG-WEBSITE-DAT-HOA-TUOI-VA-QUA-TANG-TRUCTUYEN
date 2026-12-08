<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('reviews', 'order_id')) {
                    $table->foreignId('order_id')->nullable()->after('user_id')->constrained('orders')->nullOnDelete();
                }
                if (!Schema::hasColumn('reviews', 'image')) {
                    $table->string('image')->nullable()->after('comment');
                }
                if (!Schema::hasColumn('reviews', 'seller_reply')) {
                    $table->text('seller_reply')->nullable()->after('image');
                }
                if (!Schema::hasColumn('reviews', 'is_visible')) {
                    $table->boolean('is_visible')->default(true)->after('seller_reply');
                }
                if (!Schema::hasColumn('reviews', 'edited_at')) {
                    $table->timestamp('edited_at')->nullable()->after('is_visible');
                }
            });

            Schema::table('reviews', function (Blueprint $table) {
                $table->unique(['order_id', 'product_id', 'user_id'], 'reviews_order_product_user_unique');
                $table->index(['product_id', 'is_visible', 'rating'], 'reviews_product_visible_rating_idx');
            });
        }

        if (Schema::hasTable('order_addresses')) {
            Schema::table('order_addresses', function (Blueprint $table) {
                if (!Schema::hasColumn('order_addresses', 'latitude')) {
                    $table->decimal('latitude', 10, 8)->nullable()->after('delivery_address');
                }
                if (!Schema::hasColumn('order_addresses', 'longitude')) {
                    $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique('reviews_order_product_user_unique');
                $table->dropIndex('reviews_product_visible_rating_idx');
                if (Schema::hasColumn('reviews', 'edited_at')) {
                    $table->dropColumn('edited_at');
                }
                if (Schema::hasColumn('reviews', 'is_visible')) {
                    $table->dropColumn('is_visible');
                }
            });
        }
    }
};
