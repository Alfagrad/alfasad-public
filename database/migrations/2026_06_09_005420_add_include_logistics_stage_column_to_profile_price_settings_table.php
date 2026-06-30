<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('profile_price_settings', function (Blueprint $table) {
            $table
                ->boolean('include_logistics_stage')
                ->default(false)
                ->comment('Добавлять ли товары на этапе логистики')
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('profile_price_settings', function (Blueprint $table) {
            $table->dropColumn('include_logistics_stage');
        });
    }
};
