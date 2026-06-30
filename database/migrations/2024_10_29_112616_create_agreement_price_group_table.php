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
        Schema::create('agreement_price_group', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('agreement_uuid')->constrained('agreements', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('price_group_uuid')->constrained('price_groups', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['agreement_uuid', 'price_group_uuid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreement_price_group');
    }
};
