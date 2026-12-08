<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 255);
                $table->string('contact_person', 150)->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('address', 500)->nullable();
                $table->text('notes')->nullable();
                $table->string('status', 20)->default('active');
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('product_variants')) {
            Schema::table('product_variants', function (Blueprint $table) {
                if (!Schema::hasColumn('product_variants', 'cost_price')) {
                    $table->decimal('cost_price', 12, 2)->default(0)->after('price');
                }
                if (!Schema::hasColumn('product_variants', 'reserved_stock')) {
                    $table->integer('reserved_stock')->default(0)->after('stock');
                }
                if (!Schema::hasColumn('product_variants', 'damaged_stock')) {
                    $table->integer('damaged_stock')->default(0)->after('reserved_stock');
                }
                if (!Schema::hasColumn('product_variants', 'quality_status')) {
                    $table->string('quality_status', 30)->default('good')->after('damaged_stock');
                }
                if (!Schema::hasColumn('product_variants', 'quality_note')) {
                    $table->text('quality_note')->nullable()->after('quality_status');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'order_source')) {
                    $table->string('order_source', 20)->default('online')->after('order_code');
                }
                if (!Schema::hasColumn('orders', 'sales_user_id')) {
                    $table->foreignId('sales_user_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('orders', 'warehouse_user_id')) {
                    $table->foreignId('warehouse_user_id')->nullable()->after('sales_user_id')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('orders', 'shipper_id')) {
                    $table->foreignId('shipper_id')->nullable()->after('warehouse_user_id')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('orders', 'stock_reserved')) {
                    $table->boolean('stock_reserved')->default(false)->after('status');
                }
                if (!Schema::hasColumn('orders', 'stock_exported')) {
                    $table->boolean('stock_exported')->default(false)->after('stock_reserved');
                }
                if (!Schema::hasColumn('orders', 'export_requested_at')) {
                    $table->timestamp('export_requested_at')->nullable()->after('stock_exported');
                }
                if (!Schema::hasColumn('orders', 'confirmed_at')) {
                    $table->timestamp('confirmed_at')->nullable()->after('export_requested_at');
                }
                if (!Schema::hasColumn('orders', 'shipped_at')) {
                    $table->timestamp('shipped_at')->nullable()->after('confirmed_at');
                }
                if (!Schema::hasColumn('orders', 'delivered_at')) {
                    $table->timestamp('delivered_at')->nullable()->after('shipped_at');
                }
                if (!Schema::hasColumn('orders', 'delivery_status')) {
                    $table->string('delivery_status', 40)->nullable()->after('delivered_at');
                }
                if (!Schema::hasColumn('orders', 'delivery_proof_image')) {
                    $table->string('delivery_proof_image', 500)->nullable()->after('delivery_status');
                }
                if (!Schema::hasColumn('orders', 'delivery_receiver_name')) {
                    $table->string('delivery_receiver_name', 150)->nullable()->after('delivery_proof_image');
                }
                if (!Schema::hasColumn('orders', 'delivery_failed_reason')) {
                    $table->text('delivery_failed_reason')->nullable()->after('delivery_receiver_name');
                }
                if (!Schema::hasColumn('orders', 'return_status')) {
                    $table->string('return_status', 30)->default('none')->after('delivery_failed_reason');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $cols = [
                    'order_source', 'sales_user_id', 'warehouse_user_id', 'shipper_id',
                    'stock_reserved', 'stock_exported', 'export_requested_at', 'confirmed_at',
                    'shipped_at', 'delivered_at', 'delivery_status', 'delivery_proof_image',
                    'delivery_receiver_name', 'delivery_failed_reason', 'return_status',
                ];
                foreach (['sales_user_id', 'warehouse_user_id', 'shipper_id'] as $fkCol) {
                    if (Schema::hasColumn('orders', $fkCol)) {
                        $table->dropConstrainedForeignId($fkCol);
                    }
                }
                $remaining = array_filter($cols, fn ($c) => !in_array($c, ['sales_user_id', 'warehouse_user_id', 'shipper_id']) && Schema::hasColumn('orders', $c));
                if (!empty($remaining)) {
                    $table->dropColumn($remaining);
                }
            });
        }

        if (Schema::hasTable('product_variants')) {
            Schema::table('product_variants', function (Blueprint $table) {
                $cols = array_filter(
                    ['cost_price', 'reserved_stock', 'damaged_stock', 'quality_status', 'quality_note'],
                    fn ($c) => Schema::hasColumn('product_variants', $c)
                );
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        Schema::dropIfExists('suppliers');
    }
};
