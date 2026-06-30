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
            $table->integer('discount_type')->default(3)->unsigned()->after('name')->comment('Тип скидки (3-%, 4-тип цены)');
            $table->string('type_price')->nullable()->after('segment_nomenclature_uuid')->comment('Тип цены, если тип скидки = 4');
            $table->boolean('apply_only_to_7150')->default(0)->after('apply_to_mrc')->comment('Скидка только для 7150');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('app.is_prod')) {
            return;
        }
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropColumn('discount_type', 'type_price', 'apply_only_to_7150');
        });
    }
};
