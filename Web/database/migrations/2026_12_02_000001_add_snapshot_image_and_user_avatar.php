<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('order_items') && !Schema::hasColumn('order_items', 'product_image')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('product_image', 500)->nullable()->after('product_name');
            });

            // Backfill snapshot image for existing order_items whose product still exists in products table.
            // Items whose product was already deleted (product_id is null) remain null without fabricating data.
            $items = DB::table('order_items')
                ->whereNotNull('product_id')
                ->whereNull('product_image')
                ->get(['id', 'product_id']);

            foreach ($items as $item) {
                $product = DB::table('products')->where('id', $item->product_id)->first(['name', 'image', 'sku']);
                if ($product) {
                    DB::table('order_items')
                        ->where('id', $item->id)
                        ->update([
                            'product_image' => $product->image,
                        ]);
                }
            }
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar', 500)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'product_image')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('product_image');
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('avatar');
            });
        }
    }
};
