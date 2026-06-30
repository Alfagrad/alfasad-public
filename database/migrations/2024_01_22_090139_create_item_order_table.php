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
        Schema::create('item_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['item_uuid', 'order_id']);
            $table->string('item_name')->nullable();
            $table->float('item_price', 10);
            $table->integer('item_count')->nullable()->default(1);
            $table->float('item_sum_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_order');
    }
};
