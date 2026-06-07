<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type', ['in', 'out']); // ورود یا خروج
            $table->string('item_name'); // نام کالا
            $table->integer('quantity'); // تعداد
            $table->decimal('total_amount', 15, 2); // مبلغ کل
            $table->string('category'); // دسته‌بندی کالا
            $table->text('description')->nullable(); // شرح
            $table->string('reference_number')->nullable(); // شماره فاکتور
            $table->date('transaction_date'); // تاریخ تراکنش
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_transactions');
    }
};
