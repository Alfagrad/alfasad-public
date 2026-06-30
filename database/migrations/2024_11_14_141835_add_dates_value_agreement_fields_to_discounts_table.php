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
            $table->float('value', 5, 2)->default(0)->after('name');
            $table->date('date_start')->nullable()->after('value');
            $table->date('date_end')->nullable()->after('date_start');
            $table->foreignUuid('agreement_uuid')->nullable()->after('date_end')->constrained('agreements', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('apply_to_mrc')->default(0)->after('agreement_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropForeign(['agreement_uuid']);
            $table->dropColumn(['value', 'date_start', 'date_end', 'agreement_uuid', 'apply_to_mrc']);
        });
    }
};
