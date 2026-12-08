<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Soft Deletes for Products, Categories, Promotions
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'deleted_at')) {
            Schema::table('products', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'deleted_at')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('promotions') && !Schema::hasColumn('promotions', 'deleted_at')) {
            Schema::table('promotions', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // 2. Google Maps Coordinates for Order Addresses and Customer Addresses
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

        if (Schema::hasTable('addresses')) {
            Schema::table('addresses', function (Blueprint $table) {
                if (!Schema::hasColumn('addresses', 'latitude')) {
                    $table->decimal('latitude', 10, 8)->nullable()->after('address');
                }
                if (!Schema::hasColumn('addresses', 'longitude')) {
                    $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
                }
            });
        }

        // 3. Image, Seller Reply & Order relation for Reviews
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('reviews', 'image')) {
                    $table->string('image')->nullable()->after('comment');
                }
                if (!Schema::hasColumn('reviews', 'seller_reply')) {
                    $table->text('seller_reply')->nullable()->after('image');
                }
                if (!Schema::hasColumn('reviews', 'order_id')) {
                    $table->foreignId('order_id')->nullable()->after('user_id')->constrained('orders')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'deleted_at')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'deleted_at')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('promotions') && Schema::hasColumn('promotions', 'deleted_at')) {
            Schema::table('promotions', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('order_addresses')) {
            Schema::table('order_addresses', function (Blueprint $table) {
                $table->dropColumn(['latitude', 'longitude']);
            });
        }

        if (Schema::hasTable('addresses')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->dropColumn(['latitude', 'longitude']);
            });
        }

        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropColumn(['image', 'seller_reply']);
            });
        }
    }
};
