<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('return_sales_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_product_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('return_sale_id')
                ->constrained('return_sales')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->enum('type', ['По согласованию сторон', 'Сервис', 'Брак', 'Запрет'])->default('По согласованию сторон');
            $table->decimal('return_sale_product_amount', 15, 2)->default(0);
            
            $table->enum('status', ['Принят в обработку', 'Обрабатывается', 'Выполнен', 'Отклонен'])->default('Принят в обработку');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_sales_products');
    }
};
