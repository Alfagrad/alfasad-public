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
        Schema::table('items', function (Blueprint $table) {
            $table->string('main_product_type')
                ->nullable()
                ->default(null)
                ->after('name');
            $table->string('main_product_model')
                ->nullable()
                ->default(null)
                ->after('main_product_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('main_product_type');
            $table->dropColumn('main_product_model');
        });
    }
};
