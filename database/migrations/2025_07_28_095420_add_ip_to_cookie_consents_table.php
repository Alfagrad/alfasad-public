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
        Schema::table('cookie_consents', function (Blueprint $table) {
            $table->ipAddress('ip')->after('profile_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('is_prod')) {
            return;
        }
        Schema::table('cookie_consents', function (Blueprint $table) {
            $table->dropColumn('ip');
        });
    }
};
