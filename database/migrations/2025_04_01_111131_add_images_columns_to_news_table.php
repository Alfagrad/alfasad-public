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
        Schema::table('news', function (Blueprint $table) {
            $table->string('path_image_sm')->nullable()->after('path_image');
            $table->string('path_image_md')->nullable()->after('path_image_sm');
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
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('path_image_sm', 'path_image_md');
        });
    }
};
