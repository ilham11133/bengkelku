<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('work_orders', 'code')) {
                $table->string('code')->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (! Schema::hasColumn('work_orders', 'vehicle_id')) {
                $table->foreignId('vehicle_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (! Schema::hasColumn('work_orders', 'service_type_id')) {
                $table->foreignId('service_type_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('work_orders', 'status')) {
                $table->string('status', 30)->default('pending');
            }
            if (! Schema::hasColumn('work_orders', 'complaint')) {
                $table->text('complaint')->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'service_fee')) {
                $table->unsignedBigInteger('service_fee')->default(0);
            }
            if (! Schema::hasColumn('work_orders', 'parts_total')) {
                $table->unsignedBigInteger('parts_total')->default(0);
            }
            if (! Schema::hasColumn('work_orders', 'grand_total')) {
                $table->unsignedBigInteger('grand_total')->default(0);
            }
            if (! Schema::hasColumn('work_orders', 'started_at')) {
                $table->timestamp('started_at')->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (Schema::hasColumn('work_orders', 'service_type_id')) {
                $table->dropConstrainedForeignId('service_type_id');
            }
            if (Schema::hasColumn('work_orders', 'vehicle_id')) {
                $table->dropConstrainedForeignId('vehicle_id');
            }
            if (Schema::hasColumn('work_orders', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('work_orders', 'code') ? 'code' : null,
                Schema::hasColumn('work_orders', 'status') ? 'status' : null,
                Schema::hasColumn('work_orders', 'complaint') ? 'complaint' : null,
                Schema::hasColumn('work_orders', 'service_fee') ? 'service_fee' : null,
                Schema::hasColumn('work_orders', 'parts_total') ? 'parts_total' : null,
                Schema::hasColumn('work_orders', 'grand_total') ? 'grand_total' : null,
                Schema::hasColumn('work_orders', 'started_at') ? 'started_at' : null,
                Schema::hasColumn('work_orders', 'completed_at') ? 'completed_at' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};