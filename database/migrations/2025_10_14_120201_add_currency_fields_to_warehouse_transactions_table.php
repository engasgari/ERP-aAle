<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('warehouse_transactions', function (Blueprint $table) {
            $table->decimal('unit_price_irr', 15, 2)->nullable()->comment('قیمت واحد به ریال');
            $table->decimal('unit_price_usd', 15, 2)->nullable()->comment('قیمت واحد به دلار');
        });
    }

    public function down()
    {
        Schema::table('warehouse_transactions', function (Blueprint $table) {
            $table->dropColumn(['unit_price_irr', 'unit_price_usd']);
        });
    }
};
