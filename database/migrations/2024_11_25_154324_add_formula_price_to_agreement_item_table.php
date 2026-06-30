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
        Schema::table('agreement_item', function (Blueprint $table) {
            $table->float('formula', 5, 2)->after('item_uuid')->nullable();
            $table->double('price')->after('formula')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agreement_item', function (Blueprint $table) {
            $table->dropColumn('formula', 'price');
        });
    }
};
