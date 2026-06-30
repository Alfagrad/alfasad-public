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
        Schema::create('item_scheme', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('scheme_uuid')->constrained('schemes', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['item_uuid', 'scheme_uuid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_scheme');
    }
};
