<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('work_order_parts') || ! Schema::hasTable('spareparts')) {
            return;
        }

        if (! Schema::hasColumn('work_order_parts', 'sparepart_id')) {
            return;
        }

        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->foreign('sparepart_id')
                ->references('id')
                ->on('spareparts')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('work_order_parts')) {
            return;
        }

        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->dropForeign(['sparepart_id']);
        });
    }
};