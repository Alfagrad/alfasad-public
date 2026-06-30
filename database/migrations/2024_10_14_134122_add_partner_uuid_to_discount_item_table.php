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
        Schema::table('discount_item', function (Blueprint $table) {
            $table->foreignUuid('agreement_uuid')->after('item_uuid')->nullable()->constrained('agreements', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discount_item', function (Blueprint $table) {
            $table->dropForeign(['agreement_uuid']);
            $table->dropColumn('agreement_uuid');
        });
    }
};
