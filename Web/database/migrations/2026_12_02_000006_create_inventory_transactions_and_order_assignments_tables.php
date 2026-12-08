<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('inventory_transactions')) {
            Schema::create('inventory_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_code', 40)->unique();
                $table->string('type', 30)->index(); // import, return_import, export, adjustment, reversal
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
                $table->string('product_sku', 100)->index();
                $table->string('product_name', 255);
                $table->string('variant_size', 50)->nullable();
                $table->integer('quantity_change');
                $table->integer('before_quantity');
                $table->integer('after_quantity');
                $table->integer('before_reserved')->default(0);
                $table->integer('after_reserved')->default(0);
                $table->string('unit', 30)->default('Bó');
                $table->decimal('unit_cost', 12, 2)->default(0);
                $table->string('reference_type', 50)->index(); // StockImport, StockExport, StockAudit
                $table->unsignedBigInteger('reference_id')->index();
                $table->string('reference_code', 60)->index();
                $table->string('status', 30)->default('completed')->index();
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('actor_name', 255);
                $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('approver_name', 255)->nullable();
                $table->text('note')->nullable();
                $table->timestamp('transacted_at')->index();
                $table->timestamps();

                $table->index(['reference_type', 'reference_id']);
            });
        }

        if (!Schema::hasTable('order_assignments')) {
            Schema::create('order_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->string('role_type', 30)->default('shipper'); // sales, warehouse, shipper
                $table->foreignId('assigned_to')->constrained('users')->cascadeOnDelete();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status', 30)->default('assigned');
                $table->text('note')->nullable();
                $table->timestamp('assigned_at')->nullable();
                $table->timestamps();

                $table->index(['order_id', 'role_type']);
            });
        }

        if (Schema::hasTable('stock_imports')) {
            Schema::table('stock_imports', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_imports', 'reason')) {
                    $table->string('reason', 255)->nullable()->after('document_image');
                }
                if (!Schema::hasColumn('stock_imports', 'cancelled_by')) {
                    $table->foreignId('cancelled_by')->nullable()->after('reject_reason')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('stock_imports', 'cancelled_at')) {
                    $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
                }
            });
        }

        if (Schema::hasTable('stock_import_items')) {
            Schema::table('stock_import_items', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_import_items', 'product_sku')) {
                    $table->string('product_sku', 100)->nullable()->after('variant_id');
                }
                if (!Schema::hasColumn('stock_import_items', 'product_name')) {
                    $table->string('product_name', 255)->nullable()->after('product_sku');
                }
                if (!Schema::hasColumn('stock_import_items', 'unit')) {
                    $table->string('unit', 30)->default('Bó')->after('quantity');
                }
            });
        }

        if (Schema::hasTable('stock_exports')) {
            Schema::table('stock_exports', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_exports', 'export_reason')) {
                    $table->string('export_reason', 255)->nullable()->after('export_type');
                }
                if (!Schema::hasColumn('stock_exports', 'recipient_department')) {
                    $table->string('recipient_department', 150)->nullable()->after('shipper_confirmed_at');
                }
                if (!Schema::hasColumn('stock_exports', 'cancelled_by')) {
                    $table->foreignId('cancelled_by')->nullable()->after('reject_reason')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('stock_exports', 'cancelled_at')) {
                    $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
                }
            });
        }

        if (Schema::hasTable('stock_export_items')) {
            Schema::table('stock_export_items', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_export_items', 'product_sku')) {
                    $table->string('product_sku', 100)->nullable()->after('variant_id');
                }
                if (!Schema::hasColumn('stock_export_items', 'product_name')) {
                    $table->string('product_name', 255)->nullable()->after('product_sku');
                }
                if (!Schema::hasColumn('stock_export_items', 'unit')) {
                    $table->string('unit', 30)->default('Bó')->after('quantity');
                }
            });
        }

        if (Schema::hasTable('stock_audits')) {
            Schema::table('stock_audits', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_audits', 'evidence_image')) {
                    $table->string('evidence_image', 500)->nullable()->after('note');
                }
                if (!Schema::hasColumn('stock_audits', 'cancelled_by')) {
                    $table->foreignId('cancelled_by')->nullable()->after('reject_reason')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('stock_audits', 'cancelled_at')) {
                    $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
                }
            });
        }

        if (Schema::hasTable('stock_audit_items')) {
            Schema::table('stock_audit_items', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_audit_items', 'product_sku')) {
                    $table->string('product_sku', 100)->nullable()->after('variant_id');
                }
                if (!Schema::hasColumn('stock_audit_items', 'product_name')) {
                    $table->string('product_name', 255)->nullable()->after('product_sku');
                }
                if (!Schema::hasColumn('stock_audit_items', 'unit')) {
                    $table->string('unit', 30)->default('Bó')->after('product_name');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_assignments');
        Schema::dropIfExists('inventory_transactions');

        if (Schema::hasTable('stock_imports')) {
            Schema::table('stock_imports', function (Blueprint $table) {
                if (Schema::hasColumn('stock_imports', 'cancelled_by')) {
                    $table->dropConstrainedForeignId('cancelled_by');
                }
                foreach (['reason', 'cancelled_at'] as $col) {
                    if (Schema::hasColumn('stock_imports', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('stock_import_items')) {
            Schema::table('stock_import_items', function (Blueprint $table) {
                foreach (['product_sku', 'product_name', 'unit'] as $col) {
                    if (Schema::hasColumn('stock_import_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('stock_exports')) {
            Schema::table('stock_exports', function (Blueprint $table) {
                if (Schema::hasColumn('stock_exports', 'cancelled_by')) {
                    $table->dropConstrainedForeignId('cancelled_by');
                }
                foreach (['export_reason', 'recipient_department', 'cancelled_at'] as $col) {
                    if (Schema::hasColumn('stock_exports', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('stock_export_items')) {
            Schema::table('stock_export_items', function (Blueprint $table) {
                foreach (['product_sku', 'product_name', 'unit'] as $col) {
                    if (Schema::hasColumn('stock_export_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('stock_audits')) {
            Schema::table('stock_audits', function (Blueprint $table) {
                if (Schema::hasColumn('stock_audits', 'cancelled_by')) {
                    $table->dropConstrainedForeignId('cancelled_by');
                }
                foreach (['evidence_image', 'cancelled_at'] as $col) {
                    if (Schema::hasColumn('stock_audits', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('stock_audit_items')) {
            Schema::table('stock_audit_items', function (Blueprint $table) {
                foreach (['product_sku', 'product_name', 'unit'] as $col) {
                    if (Schema::hasColumn('stock_audit_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
