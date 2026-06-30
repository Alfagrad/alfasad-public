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
            $table->foreignUuid('discount_uuid')->constrained('discounts', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('agreement_uuid')->nullable()->constrained('agreements', 'uuid');
            $table->date('date_start')->nullable();
            $table->date('date_end')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreement_discount');
    }
};
