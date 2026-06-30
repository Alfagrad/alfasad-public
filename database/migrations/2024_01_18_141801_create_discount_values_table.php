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
        Schema::create('discount_values', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('discount_uuid')->constrained('discounts', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('condition')->nullable()->default(1)->comment('Мин. к-во для скидки');
            $table->double('value')->comment('% скидки');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_values');
    }
};
