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
        Schema::create('item_segment_nomenclature', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('segment_nomenclature_uuid')->constrained('segment_nomenclatures', 'uuid', 'item_segment_nomenclature_uuid_uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('item_uuid')->constrained('items', 'uuid', 'segment_nomenclature_item_uuid_uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['segment_nomenclature_uuid', 'item_uuid'], 'segment_nomenclature_uuid_item_uuid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_segment_nomenclature');
    }
};
