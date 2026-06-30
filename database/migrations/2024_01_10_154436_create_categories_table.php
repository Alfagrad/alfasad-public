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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->integer('id_1c')->unsigned();
            $table->uuid();
            $table->unique('uuid');
            $table->string('parent_id_1c')->nullable();
            $table->foreignUuid('parent_uuid')->nullable()->constrained('categories', 'uuid')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('name')->nullable();
            $table->string('default_sort')->nullable();
            $table->boolean('is_hide')->nullable()->default(0);
            $table->string('image')->nullable();
            $table->string('image_sm')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
