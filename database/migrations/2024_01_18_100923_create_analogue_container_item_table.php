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
        Schema::create('analogue_container_item', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('analogue_container_uuid')->constrained('analogue_containers', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['item_uuid', 'container_uuid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analogue_container_item');
    }
};
