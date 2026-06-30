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
        Schema::create('profile_subscribes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->unique()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('xls_weekly')->nullable()->default(0);
            $table->boolean('news')->nullable()->default(0);
            $table->boolean('new_items')->nullable()->default(0);
            $table->boolean('copy_order')->nullable()->default(0);
            $table->boolean('change_price')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_subscribes');
    }
};
