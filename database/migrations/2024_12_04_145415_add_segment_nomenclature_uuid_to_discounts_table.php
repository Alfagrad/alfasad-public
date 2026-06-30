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
        Schema::table('discounts', function (Blueprint $table) {
            $table->foreignUuid('segment_nomenclature_uuid')->nullable()->after('selection_item_type')->constrained('segment_nomenclatures', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropForeign(['segment_nomenclature_uuid']);
            $table->dropColumn(['segment_nomenclature_uuid']);
        });
    }
};
