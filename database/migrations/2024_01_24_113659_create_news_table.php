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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('alias');
            $table->string('external_link')->nullable();
            $table->string('title_meta')->nullable();
            $table->string('description')->nullable();
            $table->text('content')->nullable();
            $table->string('path_image')->nullable();
            $table->boolean('is_show_main')->nullable()->default(1);
            $table->boolean('is_active')->nullable()->default(1);
            $table->boolean('for_opt')->nullable()->default(1);
            $table->boolean('for_retail')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
