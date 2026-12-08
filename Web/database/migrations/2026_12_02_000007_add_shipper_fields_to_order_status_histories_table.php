<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('order_status_histories')) {
            Schema::table('order_status_histories', function (Blueprint $table) {
                if (!Schema::hasColumn('order_status_histories', 'failed_reason')) {
                    $table->text('failed_reason')->nullable()->after('note');
                }
                if (!Schema::hasColumn('order_status_histories', 'proof_image')) {
                    $table->string('proof_image', 500)->nullable()->after('failed_reason');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_status_histories')) {
            Schema::table('order_status_histories', function (Blueprint $table) {
                foreach (['failed_reason', 'proof_image'] as $col) {
                    if (Schema::hasColumn('order_status_histories', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
