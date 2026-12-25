<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasBuyPrice = Schema::hasColumn('spareparts', 'buy_price');
        $hasSellPrice = Schema::hasColumn('spareparts', 'sell_price');

        if (! $hasBuyPrice || ! $hasSellPrice) {
            Schema::table('spareparts', function (Blueprint $table) use ($hasBuyPrice, $hasSellPrice) {
                if (! $hasBuyPrice) {
                    $table->decimal('buy_price', 12, 2)->nullable();
                }
                if (! $hasSellPrice) {
                    $table->decimal('sell_price', 12, 2)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        $hasBuyPrice = Schema::hasColumn('spareparts', 'buy_price');
        $hasSellPrice = Schema::hasColumn('spareparts', 'sell_price');

        if ($hasBuyPrice || $hasSellPrice) {
            Schema::table('spareparts', function (Blueprint $table) use ($hasBuyPrice, $hasSellPrice) {
                $columns = [];
                if ($hasBuyPrice) {
                    $columns[] = 'buy_price';
                }
                if ($hasSellPrice) {
                    $columns[] = 'sell_price';
                }
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};