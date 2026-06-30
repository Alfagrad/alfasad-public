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
        Schema::create('agreement_discount', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('agreement_uuid')->constrained('agreements', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('discount_uuid')->constrained('discounts', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['agreement_uuid', 'discount_uuid']);
            $table->date('date_start');
            $table->date('date_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('app.is_prod')) {
            return;
        }
        Schema::dropIfExists('agreement_discount');
    }
};
