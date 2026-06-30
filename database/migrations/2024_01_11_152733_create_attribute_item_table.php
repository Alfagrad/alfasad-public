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
        Schema::create('attribute_item', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('item_uuid')
                ->constrained('items', 'uuid')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('attribute_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['item_uuid', 'attribute_id']);
            $table->string('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_item');
    }
};
