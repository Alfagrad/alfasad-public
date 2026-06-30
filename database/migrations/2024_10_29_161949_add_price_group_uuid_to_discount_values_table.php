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
        Schema::table('discount_values', function (Blueprint $table) {
            $table->foreignUuid('price_group_uuid')->after('discount_uuid')->constrained('price_groups', 'uuid')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discount_values', function (Blueprint $table) {
            $table->dropForeign(['price_group_uuid']);
            $table->dropColumn('price_group_uuid');
        });
    }
};
