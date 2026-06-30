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
        Schema::create('discount_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('discount_uuid')->constrained('discounts', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('segment_partner_uuid')->comment('Сегмент партнеров')->nullable()->constrained('segment_partners', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('one_time_sales_volume')->comment('Разовый объем продаж')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_conditions');
    }
};
