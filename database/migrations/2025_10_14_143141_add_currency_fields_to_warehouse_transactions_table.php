<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCurrencyFieldsToWarehouseTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('warehouse_transactions', function (Blueprint $table) {
            $table->decimal('exchange_rate', 10, 4)->nullable()->after('unit_price_usd');
        });
    }

    public function down()
    {
        Schema::table('warehouse_transactions', function (Blueprint $table) {
            $table->dropColumn([ 'exchange_rate']);
        });
    }
}
